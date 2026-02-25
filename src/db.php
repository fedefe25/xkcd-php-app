<?php
declare(strict_types=1);

require_once __DIR__ . '/logger.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    $dataDir = __DIR__ . '/../data';
    if (!is_dir($dataDir)) @mkdir($dataDir, 0777, true);

    $dsn = 'sqlite:' . $dataDir . '/app.sqlite';
    $pdo = new PDO($dsn);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Idempotent schema creation
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS favorites (
            num INTEGER PRIMARY KEY,
            created_at TEXT NOT NULL DEFAULT (datetime('now'))
        );
    ");

    return $pdo;
}