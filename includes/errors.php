<?php
/**
 * Server-side i18n for error messages.
 *
 * json_error() accepts a *key* (e.g. 'err_invalid_email') and translates it
 * to the current client language.  If the key is not found the original text
 * is returned (backward compatibility).
 *
 * Placeholders:  {n}, {mb}, {limit}, {left}, {msg}, {domain}
 */

/* ─────────────────────────────────────────────
   Error dictionary  —  keys → [EN, FA, RU]
   ───────────────────────────────────────────── */
const ERR = [
    // common
    'err_method_not_allowed'          => ['Method not allowed', 'روش درخواست مجاز نیست', 'Метод не поддерживается'],
    'err_unknown_action'              => ['Unknown action', 'عمل ناشناخته', 'Неизвестное действие'],
    // session / access (keys match the literal used in helpers.php)
    'unauthorized'                    => ['Sign in required', 'ابتدا وارد شوید', 'Сначала войдите'],
    'forbidden'                       => ['Access denied', 'دسترسی مجاز نیست', 'Доступ запрещён'],
    'err_session_expired'             => ['Session expired — refresh the page', 'نشست شما منقضی شده — صفحه را رفرش کنید', 'Сессия истекла — обновите страницу'],
    'err_send_failed'                 => ['Sending failed: {msg}', 'ارسال ناموفق: {msg}', 'Ошибка отправки: {msg}'],

    // auth
    'err_invalid_email'               => ['Invalid email', 'ایمیل نامعتبر است', 'Неверный email'],
    'err_login_failed'                => ['Incorrect email or password', 'ایمیل یا رمز عبور اشتباه است', 'Неверный email или пароль'],
    'err_login_failed_attempts'       => ['Incorrect email or password — {left} attempts left', 'ایمیل یا رمز عبور اشتباه است — {left} تلاش باقی مانده', 'Неверный email или пароль — осталось попыток: {left}'],
    'err_username_taken'              => ['This username is already registered', 'این نام کاربری قبلاً ثبت شده است', 'Это имя пользователя уже зарегистрировано'],
    'err_username_format'             => ['Username must be 3–32 characters, English letters/digits and . _ -', 'نام کاربری باید ۳ تا ۳۲ کاراکتر انگلیسی و شامل حروف/عدد/. _ - باشد', 'Имя пользователя — 3–32 символа, латиница/цифры и . _ -'],
    'err_password_min_length'         => ['Password must be at least 8 characters', 'رمز عبور باید حداقل ۸ کاراکتر باشد', 'Пароль должен быть минимум 8 символов'],
    'err_password_no_alnum'           => ['Password must include a letter and a digit', 'رمز عبور باید شامل حرف و عدد باشد', 'Пароль должен содержать букву и цифру'],
    'err_reg_rate_limit'              => ['Too many registrations from this IP — try again later', 'ثبت‌نام‌های زیاد از این IP — کمی بعد تلاش کنید', 'Слишком много регистраций с этого IP — повторите позже'],
    'err_bruteforce_lockout'          => ['Too many failed attempts — wait 15 minutes', 'تلاش‌های ناموفق زیاد — ۱۵ دقیقه صبر کنید', 'Слишком много неудачных попыток — подождите 15 минут'],
    'err_invalid_token'               => ['Invalid token', 'توکن نامعتبر است', 'Неверный токен'],
    'err_qr_expired_used'             => ['This QR has expired or been used — create a new one from desktop', 'این QR منقضی شده یا استفاده شده — از دسکتاپ QR جدید بگیر', 'Этот QR-код истёк или уже использован — создайте новый с рабочего стола'],

    // send
    'err_invalid_recipient'           => ['Invalid recipient address', 'آدرس گیرنده نامعتبر است', 'Неверный адрес получателя'],
    'err_cant_send_self'              => ['You cannot send email to yourself', 'نمی‌توانید به خودتان ایمیل بزنید', 'Нельзя отправить письмо самому себе'],
    'err_subject_too_long'            => ['Subject is too long', 'موضوع خیلی طولانی است', 'Тема письма слишком длинная'],
    'err_body_too_long'               => ['Email body is too long', 'متن ایمیل خیلی طولانی است', 'Текст письма слишком длинный'],
    'err_quota_exceeded'              => ['Free send quota ({limit} emails per 6h cycle) is used up — go Premium to send more', 'سهمیه ارسال رایگان ({limit} ایمیل در هر ۶ ساعت) پر شده است. برای ارسال بیشتر پرمیوم شوید.', 'Бесплатный лимит исчерпан ({limit} писем за цикл 6 ч) — для отправки больше подключите Премиум'],
    'err_quota_exceeded_premium'      => ['Premium send quota ({limit} emails per 6h cycle) is used up', 'سهمیه ارسال پرمیوم ({limit} ایمیل در هر ۶ ساعت) پر شده است.', 'Премиум-лимит исчерпан ({limit} писем за цикл 6 ч)'],
    'err_att_max_count'               => ['Maximum {n} attachments per email', 'حداکثر {n} پیوست در هر ایمیل', 'Максимум {n} вложений на письмо'],
    'err_att_max_count_free'          => ['Maximum {n} attachments per email (Premium: {prem})', 'حداکثر {n} پیوست در هر ایمیل (پرمیوم: {prem})', 'Максимум {n} вложений на письмо (Премиум: {prem})'],
    'err_att_max_per'                 => ['Max file size is {mb} MB', 'حجم هر فایل حداکثر {mb} مگابایت است', 'Максимальный размер файла — {mb} МБ'],
    'err_att_max_total'               => ['Total attachments must not exceed {mb} MB', 'مجموع پیوست‌ها نباید از {mb} مگابایت بگذرد', 'Суммарный размер вложений — не более {mb} МБ'],
    'err_concurrent_request'          => ['Too many concurrent requests — try again', 'درخواست هم‌زمان زیاد — دوباره تلاش کنید', 'Слишком много одновременных запросов — повторите'],

    // schedule
    'err_schedule_not_found'          => ['Schedule not found or already sent', 'زمان‌بندی یافت نشد یا قبلاً ارسال شده', 'Расписание не найдено или уже отправлено'],
    'err_invalid_date_format'         => ['Invalid date format (example: 2026-11-17 09:30)', 'قالب زمان نامعتبر است (مثال: 2026-11-17 09:30)', 'Неверный формат даты (пример: 2026-11-17 09:30)'],
    'err_schedule_future'             => ['Send time must be in the future', 'زمان ارسال باید در آینده باشد', 'Время отправки должно быть в будущем'],
    'err_schedule_too_far'            => ['Send time can be at most 90 days ahead', 'زمان ارسال حداکثر می‌تواند ۹۰ روز بعد باشد', 'Время отправки — максимум через 90 дней'],
    'err_one_schedule_per_day'        => ['You already have a scheduled email for this day — only one per day', 'برای این روز قبلاً یک ایمیل زمان‌شده دارید — هر روز только один', 'У вас уже есть отложенное письмо на этот день — разрешено одно в день'],
    'err_sched_att_max'               => ['Scheduled email attachment max 1 MB', 'حجم پیوست ایمیل زمان‌شده حداکثر ۱ مگابایت است', 'Вложение для отложенного письма — максимум 1 МБ'],
    'err_invalid_attachment'          => ['Invalid attachment', 'فایل پیوست نامعتبر است', 'Неверное вложение'],
    'err_invalid_attachment_format'   => ['Invalid attachment format', 'قالب پیوست نامعتبر است', 'Неверный формат вложения'],
    'err_attachment_save_failed'      => ['Attachment save failed', 'ذخیره پیوست ناموفق بود', 'Ошибка сохранения вложения'],
    'err_file_save_failed'            => ['File save failed: {msg}', 'ذخیره فایل ناموفق: {msg}', 'Ошибка сохранения файла: {msg}'],
    'err_max_pending_schedules'       => ['Maximum 5 pending scheduled emails — cancel one and try again', 'حداکثر ۵ ایمیل زمان‌شده‌ی در انتظار دارید. اول یکی را لغو کنید', 'Максимум 5 ожидающих отложенных писем — отмените одно и повторите'],

    // admin
    'err_admin_already_premium'       => ['Admins don\'t need to be upgraded', 'ادمین‌ها نیاز به ارتقا ندارند', 'Администраторы не требуют повышения'],
    'err_admin_email_domain'          => ['Admin email must be on the @{domain} domain', 'ایمیل ادمین باید روی دامنه @{domain} باشد', 'Email администратора должен быть на домене @{domain}'],
    'err_password_too_short'          => ['New password must be at least 8 characters', 'رمز جدید باید حداقل ۸ کاراکتر باشد', 'Новый пароль — минимум 8 символов'],
    'err_password_is_seed'            => ['New password cannot be the seed password', 'رمز جدید نمی‌تواند رمز اولیه باشد', 'Новый пароль не может быть начальным'],
    'err_admin_cant_demote'           => ['You cannot remove yourself from admin', 'نمی‌توانید خودتان را از ادمینی خارج کنید', 'Нельзя снять с себя роль администратора'],
    'err_admin_no_override'           => ['You don\'t need an override — you\'re an admin', 'برای خودتان override لازم نیست — ادمین هستید', 'Вам не нужно переопределение — вы администратор'],
    'err_min_one_admin'               => ['At least one admin must remain', 'حداقل یک ادمین باید بماند', 'Должен остаться хотя бы один администратор'],
    'err_new_admin_password_too_short' => ['New admin password must be at least 8 characters', 'رمز ادمین جدید باید حداقل ۸ کاراکتر باشد', 'Новый пароль администратора — минимум 8 символов'],
    'err_invalid_kind'                => ['Invalid kind', 'نوع نامعتبر است', 'Неверный тип'],
    'err_invalid_extension'           => ['Invalid extension', 'پسوند نامعتبر است', 'Неверное расширение'],
    'err_purge_incomplete'            => ['Purge incomplete — try again', 'پاکسازی نیمه‌کاره — دوباره تلاش کنید', 'Полная очистка не завершена — повторите'],

    // requests
    'err_request_not_found'           => ['Request not found or already reviewed', 'درخواست یافت نشد یا قبلاً بررسی شده', 'Запрос не найден или уже рассмотрён'],
    'err_request_type_invalid'        => ['Invalid request type', 'نوع درخواست نامعتبر است', 'Неверный тип запроса'],
    'err_request_value_range'         => ['Quota value must be between 1 and 100000', 'مقدار درخواست باید بین ۱ تا ۱۰۰۰۰۰ باشد', 'Значение запроса должно быть от 1 до 100000'],
    'err_reason_too_short'            => ['Please provide a more detailed reason (min 10 characters)', 'دلیل درخواست را کامل‌تر بنویس (حداقل ۱۰ کاراکتر)', 'Укажите более подробную причину (минимум 10 символов)'],
    'err_reason_too_long'             => ['Request reason is too long', 'دلیل درخواست خیلی طولانی است', 'Причина запроса слишком длинная'],
    'err_max_pending_requests_3'      => ['Maximum 3 pending requests — wait until reviewed', 'حداکثر ۳ درخواست در انتظار — تا بررسی شدن صبر کنید', 'Максимум 3 ожидающих запроса — подождите до рассмотрения'],
    'err_max_daily_requests'          => ['Maximum 5 requests per day — try again tomorrow', 'حداکثر ۵ درخواست در روز — فردا دوباره تلاش کنید', 'Максимум 5 запросов в день — повторите завтра'],
    'err_request_pending'             => ['You already have a pending review for this type of request', 'برای این نوع درخواست، یک درخواست در انتظار بررسی دارید', 'У вас уже есть ожидающее рассмотрение запрос этого типа'],

    // generic
    'err_not_found'                   => ['Not found', 'یافت نشد', 'Не найдено'],
    'err_message_not_found'           => ['Message not found', 'پیام یافت نشد', 'Сообщение не найдено'],
];

/* ─────────────────────────────────────────────
   Language detection  —  session → Accept-Language → 'en'
   ───────────────────────────────────────────── */

/**
 * Language for server-generated messages.
 * Priority: explicit client preference (X-Language / session) → Accept-Language → 'en'.
 * Replaces the old session-only current_lang() in helpers.php.
 */
function current_lang(): string {
    static $cached = null;
    if ($cached !== null) return $cached;

    $supported = ['en' => 1, 'fa' => 1, 'ru' => 1];   // независим от SUPPORTED_LANGS в helpers.php

    // 1. explicit preference sent by the SPA with every request
    $explicit = strtolower(trim((string)($_SERVER['HTTP_X_LANGUAGE'] ?? '')));
    if (isset($supported[$explicit])) return $cached = $explicit;

    // 2. session language (persisted by api/lang.php, also set at login/register)
    if (session_status() === PHP_SESSION_ACTIVE && !empty($_SESSION['lang'])) {
        $l = strtolower((string)$_SESSION['lang']);
        if (isset($supported[$l])) return $cached = $l;
    }

    // 3. browser Accept-Language, e.g. "ru-RU,ru;q=0.9,en;q=0.8"
    foreach (explode(',', (string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '')) as $part) {
        if (preg_match('/^\s*([a-z]{2})/i', $part, $m)) {
            $l = strtolower($m[1]);
            if (isset($supported[$l])) return $cached = $l;
        }
    }

    // 4. default
    return $cached = 'en';
}

/** Translate an error key, substituting {placeholder}s.  Returns the input if not a known key. */
function err_translate(string $key, array $vars = []): string {
    if (!isset(ERR[$key])) return $key;  // backward compat — raw text passed through as-is
    $lang = current_lang();
    $idx = ['fa' => 1, 'ru' => 2][$lang] ?? 0;
    $text = ERR[$key][$idx];
    foreach ($vars as $k => $v) {
        $text = str_replace('{' . $k . '}', (string)$v, $text);
    }
    return $text;
}


/**
 * Send a JSON error response.
 *
 * @param string      $key_or_text  error key (from ERR) or raw text (passed through)
 * @param int         $code         HTTP status code
 * @param array       $vars         associative placeholders for the key
 */
function json_error(string $key_or_text, int $code = 400, array $vars = []): void {
    $text = err_translate($key_or_text, $vars);
    json_out(['ok' => false, 'error' => $text], $code);
}
