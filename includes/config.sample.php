<?php
/**
 * TempMail — Configuration
 * Copy config.sample.php to config.php and fill in your environment.
 *
 * On serverless (Netlify/Vercel) values come from environment variables;
 * the hardcoded defaults below are the cPanel fallback.
 */

// ── Helper: env-first with fallback ──────────────────────
function _env(string $key, $fallback = '') {
    $v = getenv($key);
    return ($v === false || $v === '') ? $fallback : $v;
}
function _env_int(string $key, int $fallback): int {
    $v = getenv($key);
    return ($v === false || $v === '') ? $fallback : (int)$v;
}

// ── Platform flag ────────────────────────────────────────
// SERVERLESS can be set explicitly (netlify.toml / vercel.json); Vercel also
// always injects VERCEL=1 into function runtime, so detect it as a fallback.
define('SERVERLESS',
    (getenv('SERVERLESS') !== false && getenv('SERVERLESS') !== '')
    || (getenv('VERCEL') !== false && getenv('VERCEL') !== '')
);

// ── Database ─────────────────────────────────────────────
// DB_DSN (serverless, e.g. PlanetScale) takes precedence over host+name.
$dsn = getenv('DB_DSN');
if ($dsn) {
    define('DB_DSN', $dsn);
} else {
    define('DB_DSN', 'mysql:host=' . _env('DB_HOST', 'localhost')
        . ';dbname=' . _env('DB_NAME', 'tempmail')
        . ';charset=' . _env('DB_CHARSET', 'utf8mb4'));
}
define('DB_USER', _env('DB_USER', 'tempmail'));
define('DB_PASS', _env('DB_PASS', 'change-me-db-password'));
define('DB_CHARSET', _env('DB_CHARSET', 'utf8mb4'));

// ── Domain / App ─────────────────────────────────────────
define('APP_DOMAIN', _env('APP_DOMAIN', 'temp.metora.ir'));
define('MAIL_DOMAIN', _env('MAIL_DOMAIN', 'metora.ir'));
define('APP_URL', _env('APP_URL', 'https://temp.metora.ir'));
define('APP_NAME', _env('APP_NAME', 'Metora TempMail'));

// ── Limits (free tier) ───────────────────────────────────
define('MAX_UPLOAD_MB', _env_int('MAX_UPLOAD_MB', 2));
define('MAX_UPLOAD_BYTES', MAX_UPLOAD_MB * 1048576);
define('INBOX_LIMIT_FREE', _env_int('INBOX_LIMIT_FREE', 50));
define('SEND_LIMIT_FREE', _env_int('SEND_LIMIT_FREE', 10));
define('ATTACH_LIMIT_FREE', _env_int('ATTACH_LIMIT_FREE', 1));
define('PREMIUM_PRICE', _env_int('PREMIUM_PRICE', 10));

// Premium (admin/premium) gets: unlimited inbox, 100 sends/cycle, 5 attachments
define('INBOX_LIMIT_PREMIUM', _env_int('INBOX_LIMIT_PREMIUM', 500));
define('SEND_LIMIT_PREMIUM', _env_int('SEND_LIMIT_PREMIUM', 100));
define('ATTACH_LIMIT_PREMIUM', _env_int('ATTACH_LIMIT_PREMIUM', 5));

// ── Lifecycles ───────────────────────────────────────────
define('TTL_DAYS', _env_int('TTL_DAYS', 10));
define('RESET_HOURS', _env_int('RESET_HOURS', 6));

// ── Admin ────────────────────────────────────────────────
define('ADMIN_EMAIL', _env('ADMIN_EMAIL', 'admin@metora.ir'));
define('ADMIN_SEED_PASSWORD', _env('ADMIN_SEED_PASSWORD', 'change-me-admin-password'));
define('SUPPORT_TELEGRAM', _env('SUPPORT_TELEGRAM', 'daronelydev'));
define('SUPPORT_PHONE', _env('SUPPORT_PHONE', '09999960295'));

// ── Sessions ─────────────────────────────────────────────
// On serverless, file-based sessions don't persist — use DB sessions.
define('SESSION_NAME', _env('SESSION_NAME', 'TMSESS'));
define('SESSION_LIFETIME', _env_int('SESSION_LIFETIME', 0));

// ── Security ─────────────────────────────────────────────
// PEPPER is mixed into password hashes — set a long random string and never
// change it after accounts exist (it would invalidate stored hashes).
define('PEPPER', _env('PEPPER', 'change-this-to-a-long-random-string'));
define('BCRYPT_COST', _env_int('BCRYPT_COST', 11));

// ── State / Storage ──────────────────────────────────────
// On serverless the filesystem is ephemeral; /tmp is the only writable dir.
define('STATE_DIR', SERVERLESS
    ? (rtrim(sys_get_temp_dir(), '/') . '/metora-state')
    : __DIR__ . '/../state');
define('STORAGE_DIR', SERVERLESS
    ? (rtrim(sys_get_temp_dir(), '/') . '/metora-storage')
    : __DIR__ . '/../storage');

// ── Catch-all mailbox (IMAP polling for incoming mail) ───
define('CATCHALL_USER', _env('CATCHALL_USER', 'tempmail@metora.ir'));
define('CATCHALL_PASS', _env('CATCHALL_PASS', 'change-me-mailbox-password'));
