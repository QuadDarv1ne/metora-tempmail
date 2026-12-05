<?php
/** Minimal standalone helpers for CLI contexts (pipe, cron) — no sessions. */
if (!defined('MAX_UPLOAD_BYTES')) exit('config missing');

function cli_db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $pdo;
}
