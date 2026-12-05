// Заменяет текстовые литералы json_error() на ключи из словаря ERR.
// Карта «текст → ключ» строится из includes/errors.php, поэтому персидский
// нигде не переписывается вручную и не может рассинхронизироваться.
//
// Вызовы с конкатенацией ('текст' . $var) ПРОПУСКАЮТСЯ и выводятся в отчёт —
// их нужно переводить на шаблоны {placeholder} вручную.
const fs = require('fs');

const files = [
  'api/admin.php', 'api/auth.php', 'api/requests.php', 'api/schedule.php',
  'api/send.php', 'api/delete.php', 'api/export.php', 'api/message.php',
  'api/lang.php', 'api/qr.php',
];

/* ── 1. строим карту текст → ключ из errors.php ── */
const dict = fs.readFileSync('includes/errors.php', 'utf8');
const textToKey = new Map();
const rowRe = /'(err_[a-z0-9_]+)'\s*=>\s*\['((?:[^'\\]|\\.)*)',\s*'((?:[^'\\]|\\.)*)',\s*'((?:[^'\\]|\\.)*)'\]/g;
let r;
while ((r = rowRe.exec(dict)) !== null) {
  const [, key, en, fa, ru] = r;
  const add = (txt) => {
    if (txt.includes('{')) return;          // шаблоны сопоставимы только вручную
    textToKey.set(txt, key);
    if (/^[\x20-\x7e]*$/.test(txt)) textToKey.set(txt.toLowerCase(), key);  // ASCII — без учёта регистра
  };
  add(fa); add(en); add(ru);
}
console.log('словарь ERR:', textToKey.size, 'значений для сопоставления');

/* ── 2. проходим по json_error('...') ── */
const RE = /json_error\(\s*'((?:[^'\\]|\\.)*)'/g;
let replaced = 0;
const skippedConcat = [];
const unknown = [];

for (const f of files) {
  const src = fs.readFileSync(f, 'utf8');
  let out = '', last = 0, m;
  RE.lastIndex = 0;
  while ((m = RE.exec(src)) !== null) {
    const lit = m[1];
    // что идёт сразу после закрывающей кавычки?
    const afterIdx = m.index + m[0].length;
    const after = src.slice(afterIdx, afterIdx + 40);
    const isConcat = /^\s*\./.test(after);

    const key = textToKey.get(lit);
    if (isConcat) {
      skippedConcat.push(`${f}:${src.slice(0, m.index).split('\n').length}  ${JSON.stringify(lit)}`);
    } else if (!key) {
      unknown.push(`${f}:${src.slice(0, m.index).split('\n').length}  ${JSON.stringify(lit)}`);
    } else {
      out += src.slice(last, m.index) + "json_error('" + key + "'";
      last = afterIdx;
      replaced++;
    }
  }
  out += src.slice(last);
  if (out !== src) fs.writeFileSync(f, out);
}

const ascii = (s) => s.replace(/[^\x20-\x7e]/g, (ch) => '\\u' + ch.charCodeAt(0).toString(16).padStart(4, '0'));
console.log('\nзаменено вызовов:', replaced);
console.log('\nпропущено (конкатенация — нужен {placeholder}, правка вручную):', skippedConcat.length);
skippedConcat.forEach((s) => console.log('  ' + ascii(s)));
console.log('\nне найдено в словаре:', unknown.length);
unknown.forEach((s) => console.log('  ' + ascii(s)));
