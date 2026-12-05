// Вспомогательный скрипт: собирает все литералы json_error из api/*.php
// в ASCII-safe вид, чтобы их можно было точно перенести в словарь переводов.
const fs = require('fs');

const files = [
  'api/admin.php', 'api/auth.php', 'api/requests.php', 'api/schedule.php',
  'api/send.php', 'api/delete.php', 'api/export.php', 'api/message.php',
  'api/lang.php', 'api/qr.php',
];

// json_error( 'текст' ...   — ловим только одинарные кавычки без вложенных
const RE = /json_error\(\s*'((?:[^'\\]|\\.)*)'/g;

const calls = [];
for (const f of files) {
  const src = fs.readFileSync(f, 'utf8');
  RE.lastIndex = 0;
  let m;
  while ((m = RE.exec(src)) !== null) {
    calls.push({ file: f, line: src.slice(0, m.index).split('\n').length, lit: m[1] });
  }
}

// литералы, которые не удалось подхватить (двойные кавычки / конкатенация)
const rawCount = calls.length;
let totalInFiles = 0;
for (const f of files) {
  totalInFiles += (fs.readFileSync(f, 'utf8').match(/json_error\(/g) || []).length;
}

const uniq = [...new Set(calls.map((c) => c.lit))].sort();
fs.writeFileSync('err-literals.json', JSON.stringify({ calls, uniq }, null, 1));

// Windows-консоль не переваривает UTF-8, поэтому печатаем \u-экранированный вид
const ascii = (s) => JSON.stringify(s).replace(/[^\x20-\x7e]/g, (ch) => '\\u' + ch.charCodeAt(0).toString(16).padStart(4, '0'));
for (const u of uniq) console.log(ascii(u));
console.log('--- caught:', rawCount, '| json_error( in files:', totalInFiles, '| unique:', uniq.length);
