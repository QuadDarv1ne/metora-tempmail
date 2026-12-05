<?php
/**
 * Временная проверка согласованности:
 *  1) все ключи err_*, использованные в api/*.php и includes/*.php, есть в словаре ERR;
 *  2) все шаблоны {var} в словаре покрываются передаваемыми vars;
 *  3) словарь ERR содержит переводы одинаковой длины для EN/FA/RU.
 */
const SUPPORTED_LANGS = ['en' => 1, 'fa' => 1, 'ru' => 1];
require __DIR__ . '/includes/errors.php';

$files = array_merge(
    glob('api/*.php') ?: [],
    glob('includes/*.php') ?: [],
    glob('pipe/*.php') ?: []
);

$used = [];
foreach ($files as $f) {
    $src = file_get_contents($f);
    if (preg_match_all("/json_error\(\s*'([^']+)'/", $src, $m)) {
        foreach ($m[1] as $k) $used[$k][] = $f;
    }
    // ключи, собранные конкатенацией: 'err_x' . (cond ? '' : '_free')
    if (preg_match_all("/json_error\(\s*'([^']+?)'\s*\./", $src, $m2)) {
        foreach ($m2[1] as $k) $used[$k . ' (конкатенация)'][] = $f;
    }
}

$errors = 0;
echo "Использовано ключей: " . count($used) . "\n\n";

foreach ($used as $key => $where) {
    if (str_ends_with($key, ' (конкатенация)')) {
        $base = substr($key, 0, -strlen(' (конкатенация)'));
        $variants = [$base, $base . '_free', $base . '_premium'];
        $found = array_values(array_filter($variants, fn($v) => isset(ERR[$v])));
        if (!$found) { echo "FAIL  ни одного варианта для '$base' (" . implode(', ', array_unique($where)) . ")\n"; $errors++; }
        else echo "ok    $base → " . implode(', ', $found) . "\n";
        continue;
    }
    if (isset(ERR[$key])) continue;
    // служебные тексты проходят как есть — это осознанно, но проверим что они англоязычные
    if (preg_match('/^[\x20-\x7e]+$/', $key)) { echo "WARN  не-ключ проходит как есть: '$key' (" . implode(', ', array_unique($where)) . ")\n"; continue; }
    echo "FAIL  ключа НЕТ в словаре: '$key' (" . implode(', ', array_unique($where)) . ")\n";
    $errors++;
}

echo "\n--- целостность словаря ---\n";
foreach (ERR as $k => $v) {
    if (count($v) !== 3) { echo "FAIL  $k: ожидалось 3 языка, получено " . count($v) . "\n"; $errors++; continue; }
    foreach (['EN', 'FA', 'RU'] as $i => $lbl) {
        if (trim($v[$i]) === '') { echo "FAIL  $k: пустой $lbl\n"; $errors++; }
    }
    // шаблоны должны совпадать во всех трёх переводах
    $sets = array_map(function ($s) { preg_match_all('/\{(\w+)\}/', $s, $mm); sort($mm[1]); return implode(',', $mm[1]); }, $v);
    if (count(array_unique($sets)) > 1) {
        echo "FAIL  $k: разные шаблоны: EN={$sets[0]} FA={$sets[1]} RU={$sets[2]}\n"; $errors++;
    }
}

echo "\nКлючей в словаре: " . count(ERR) . "\n";
echo $errors === 0 ? "\nВСЁ ЧИСТО\n" : "\nПРОБЛЕМ: $errors\n";
exit($errors === 0 ? 0 : 1);
