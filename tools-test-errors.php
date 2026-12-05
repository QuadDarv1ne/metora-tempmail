<?php
/**
 * Временный smoke-тест перевода ошибок (includes/errors.php).
 * Запуск:  php tools-test-errors.php <режим>
 * режимы:  en | ru | fa | xlang | passthrough
 * Каждый режим — отдельный процесс, т.к. current_lang() кэширует результат.
 */
const SUPPORTED_LANGS = ['en' => 'ltr', 'fa' => 'rtl', 'ru' => 'ltr'];
require __DIR__ . '/includes/errors.php';

$mode = $argv[1] ?? 'en';
$pass = true;
$report = function (string $label, string $got, string $needle) use (&$pass) {
    $ok = $needle === '' ? true : str_contains($got, $needle);
    if (!$ok) $pass = false;
    echo ($ok ? 'PASS' : 'FAIL') . " | $label | $got\n";
};

switch ($mode) {
    case 'en':
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'en-US,en;q=0.9';
        $report('Accept-Language en', err_translate('err_quota_exceeded', ['limit' => 10]), 'quota');
        break;
    case 'ru':
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'ru-RU,ru;q=0.9,en;q=0.8';
        $report('Accept-Language ru', err_translate('err_quota_exceeded', ['limit' => 10]), 'лимит');
        $report('шаблон {limit}', err_translate('err_quota_exceeded', ['limit' => 10]), '10 писем');
        break;
    case 'fa':
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'fa-IR,fa;q=0.9';
        $report('Accept-Language fa', err_translate('err_quota_exceeded', ['limit' => 10]), 'سهمیه');
        break;
    case 'xlang':
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'en-US';
        $_SERVER['HTTP_X_LANGUAGE'] = 'ru';
        $report('X-Language ru поверх EN', err_translate('err_att_max_count_free', ['n' => 1, 'prem' => 5]), 'Премиум');
        break;
    case 'passthrough':
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'ru';
        $raw = 'legacy text passthrough';
        $report('неизвестный ключ как есть', err_translate($raw), $raw);
        break;
    default:
        echo "неизвестный режим\n"; exit(1);
}
exit($pass ? 0 : 1);
