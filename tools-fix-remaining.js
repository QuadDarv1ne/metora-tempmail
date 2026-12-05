// Заменяет литералы json_error() на ключи по номерам строк
// (персидский текст в исходниках не переписывается вручную).
const fs = require('fs');

const targets = [
  { file: 'api/requests.php', line: 66, key: 'err_reason_too_short' },
  { file: 'api/schedule.php', line: 85, key: 'err_one_schedule_per_day' },
  { file: 'api/schedule.php', line: 93, key: 'err_max_pending_schedules' },
  { file: 'api/schedule.php', line: 103, key: 'err_sched_att_max' },
];

const byFile = new Map();
for (const t of targets) {
  if (!byFile.has(t.file)) byFile.set(t.file, []);
  byFile.get(t.file).push(t);
}

for (const [file, list] of byFile) {
  const lines = fs.readFileSync(file, 'utf8').split('\n');
  for (const t of list) {
    const i = t.line - 1;
    const before = lines[i];
    if (!before.includes('json_error(')) {
      console.log(`ПРОПУЩЕНО ${file}:${t.line} — нет json_error: ${JSON.stringify(before.trim().slice(0, 60))}`);
      continue;
    }
    const after = before.replace(/(json_error\(\s*)'((?:[^'\\]|\\.)*)'/, `$1'${t.key}'`);
    if (after === before) {
      console.log(`НЕ ЗАМЕНЕНО ${file}:${t.line}`);
      continue;
    }
    lines[i] = after;
    console.log(`OK ${file}:${t.line} → ${t.key}`);
  }
  fs.writeFileSync(file, lines.join('\n'));
}
