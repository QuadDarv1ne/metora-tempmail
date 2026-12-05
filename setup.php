<?php
/**
 * Installer — visit /setup.php once, then DELETE this file.
 * Creates tables, seeds the admin account, creates storage/state dirs.
 * On serverless, run via CLI or a deploy hook (filesystem is ephemeral).
 */
require_once file_exists(__DIR__ . '/includes/config.php')
    ? __DIR__ . '/includes/config.php'
    : __DIR__ . '/includes/config.sample.php';
require_once __DIR__ . '/includes/db.php';

header('Content-Type: text/plain; charset=utf-8');

if (php_sapi_name() === 'cli') {
    echo "CLI install\n";
    db_install();
    db_migrate();
    echo "OK — tables created, admin seeded: " . ADMIN_EMAIL . "\n";
    exit(0);
}

// only allow once (config gate) — skip lock on serverless (ephemeral FS)
$lock = STORAGE_DIR . '/.installed';
if (!SERVERLESS && file_exists($lock)) {
    echo "Already installed. Delete storage/.installed to re-run (data will be kept).\n";
    exit;
}

if (!is_dir(STORAGE_DIR)) @mkdir(STORAGE_DIR . '/att', 0750, true);
if (!is_dir(STATE_DIR)) @mkdir(STATE_DIR, 0750, true);

try {
    db_install();
    db_migrate();
    if (!SERVERLESS) file_put_contents($lock, date('c'));
    echo "INSTALL OK\n";
    echo "admin: " . ADMIN_EMAIL . "\n";
    echo "storage: " . STORAGE_DIR . "\n";
    echo "state:   " . STATE_DIR . "\n";
    if (SERVERLESS) echo "NOTE: serverless mode — schema is in DB, filesystem is ephemeral.\n";
    echo "NOW DELETE setup.php\n";
} catch (Throwable $e) {
    echo "INSTALL FAILED: " . $e->getMessage() . "\n";
}
