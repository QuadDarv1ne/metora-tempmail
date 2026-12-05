// Добавляет ключ err_bad_response в три блока словаря i18n.js.
// Вставка позиционная: err_generic встречается ровно три раза — в блоках en, fa, ru
// в этом порядке. Персидский вставляется через \u-коды (без ручного копирования).
const fs = require('fs');

const file = 'assets/js/i18n.js';
let src = fs.readFileSync(file, 'utf8');

// «خطای ارتباطی» — ошибка соединения
const FA = '\u062e\u0637\u0627\u06cc \u0627\u0631\u062a\u0628\u0627\u0637\u06cc';
const values = {
  en: 'Bad server response',
  fa: FA,
  ru: 'Некорректный ответ сервера',
};

const lines = src.split('\n');
const order = ['en', 'fa', 'ru'];
let hits = 0;
for (let i = 0; i < lines.length; i++) {
  if (!/^\s*err_generic:/.test(lines[i])) continue;
  const lang = order[hits];
  if (!lang) { console.log('ЛИШНИЙ err_generic на строке ' + (i + 1)); continue; }
  const indent = lines[i].match(/^\s*/)[0];
  lines.splice(i + 1, 0, indent + "err_bad_response: '" + values[lang] + "',");
  hits++;
  i++; // пропустить вставленную строку
}
console.log('обработано err_generic:', hits, '(ожидалось 3)');
if (hits === 3) {
  fs.writeFileSync(file, lines.join('\n'));
  console.log('файл записан');
} else {
  console.log('ФАЙЛ НЕ ИЗМЕНЁН');
}
