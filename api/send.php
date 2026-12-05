<?php
require_once __DIR__ . '/../includes/mailer.php';

$u = require_user();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') json_error('err_method_not_allowed', 405);

$to = strtolower(trim($_POST['to'] ?? ''));
$subject = trim($_POST['subject'] ?? '');
$body = $_POST['body'] ?? '';

if (!valid_email($to)) json_error('err_invalid_recipient');
if ($to === $u['email']) json_error('err_cant_send_self');
if (mb_strlen($subject) > 500) json_error('err_subject_too_long');
if (mb_strlen($body) > 100000) json_error('err_body_too_long');

/* ── attachments (validated BEFORE the quota lock so we never hold
      the account lock while moving files) ── */
$attachments = [];
$total = 0;
$files = $_FILES['attachments'] ?? null;
if ($files && is_array($files['name'])) {
    $count = count($files['name']);
    if ($count > att_limit($u)) json_error('حداکثر ' . att_limit($u) . ' پیوست در هر ایمیل' . (is_premium($u) ? '' : ' (پرمیوم: ۵)'));
    for ($i = 0; $i < $count; $i++) {
        if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) continue;
        $one = [
            'name' => $files['name'][$i],
            'type' => $files['type'][$i],
            'tmp_name' => $files['tmp_name'][$i],
            'error' => $files['error'][$i],
            'size' => $files['size'][$i],
        ];
        if ($one['size'] > MAX_UPLOAD_BYTES) json_error('حجم هر فایل حداکثر ' . MAX_UPLOAD_MB . ' مگابایت است');
        $total += $one['size'];
        if ($total > MAX_UPLOAD_BYTES * 2) json_error('مجموع پیوست‌ها نباید از ' . (MAX_UPLOAD_MB * 2) . ' مگابایت بگذرد');
        try { $attachments[] = store_attachment($one); }
        catch (RuntimeException $e) { json_error('ذخیره فایل ناموفق: ' . $e->getMessage()); }
    }
}

/* ── ATOMIC quota reservation ─────────────────────────────
   cPanel: GET_LOCK serializes concurrent sends per account.
   Serverless (PlanetScale): row-level lock via SELECT … FOR UPDATE
   inside a transaction (GET_LOCK is unsupported on Vitess). */
$pdo = db();

if (SERVERLESS) {
    $pdo->beginTransaction();
    // lock the account row — concurrent sends block here
    $stmt = $pdo->prepare("SELECT id FROM accounts WHERE id = ? FOR UPDATE");
    $stmt->execute([$u['id']]);
} else {
    $lockKey = 'tm_send_' . (int)$u['id'];
    $lock = $pdo->prepare("SELECT GET_LOCK(?, 5) AS l");
    $lock->execute([$lockKey]);
    if ((int)$lock->fetch()['l'] !== 1) json_error('err_concurrent_request', 429);
}

try {
    $cycle = current_cycle_id();
    $used = send_quota_used((int)$u['id']);
    $limit = send_quota_limit($u);
    if ($limit !== PHP_INT_MAX && $used >= $limit) {
        if (SERVERLESS) { $pdo->rollBack(); }
        else { $pdo->query("SELECT RELEASE_LOCK('$lockKey')"); }
        json_error(is_premium($u)
            ? "سهمیه ارسال پرمیوم ($limit ایمیل در هر ۶ ساعت) پر شده است."
            : "سهمیه ارسال رایگان ($limit ایمیل در هر ۶ ساعت) پر شده است. برای ارسال بیشتر پرمیوم شوید.", 429);
    }

    // reserve the slot FIRST (even if the MTA later fails we keep the slot —
    // retrying users should not get free extra attempts past the cap)
    $pdo->prepare("INSERT INTO send_log (account_id, cycle_id) VALUES (?,?)")
        ->execute([$u['id'], $cycle]);

    $mail = ['from' => $u['email'], 'to' => $to, 'subject' => $subject, 'body' => $body];
    $res = send_mail($mail, $attachments);
    if (!$res['ok']) {
        // release the reserved slot — the mail never left the server.
        // In the serverless transaction the INSERT is rolled back anyway;
        // the explicit DELETE is only meaningful on the cPanel path.
        if (!SERVERLESS) {
            $pdo->prepare("DELETE FROM send_log WHERE account_id=? AND cycle_id=? AND id=LAST_INSERT_ID()")->execute([$u['id'], $cycle]);
        }
        if (SERVERLESS) { $pdo->rollBack(); }
        else { $pdo->query("SELECT RELEASE_LOCK('$lockKey')"); }
        json_error($res['error'] . ($res['detail'] ? ' — ' . $res['detail'] : ''), 500);
    }

    save_sent_copy((int)$u['id'], $mail, $attachments);
} finally {
    // commit/rollback only if the transaction is still active
    // (json_error() exits after a rollback, so guard against "no active transaction")
    if (SERVERLESS && $pdo->inTransaction()) { $pdo->commit(); }
    if (!SERVERLESS) { $pdo->query("SELECT RELEASE_LOCK('$lockKey')"); }
}

json_out(['ok' => true, 'sent_to' => $to,
          'quota_left' => $limit === PHP_INT_MAX ? null : max(0, $limit - $used - 1)]);
