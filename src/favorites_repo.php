<?php
declare(strict_types=1);

require_once __DIR__ . '/logger.php';
require_once __DIR__ . '/db.php';

function fav_list(): array {
    $pdo = db();

    $stmt = $pdo->prepare("SELECT num FROM favorites ORDER BY num ASC");
    $stmt->execute();

    $rows = $stmt->fetchAll();
    return array_map(fn($r) => (int)$r['num'], $rows);
}

function fav_is(int $num): bool {
    if ($num < 1) return false;

    $pdo = db();
    $stmt = $pdo->prepare("SELECT 1 FROM favorites WHERE num = :num LIMIT 1");
    $stmt->execute([':num' => $num]);

    return (bool)$stmt->fetchColumn();
}

function fav_toggle(int $num): void {
    if ($num < 1) throw new Exception('Invalid favorite number.');

    $pdo = db();

    if (fav_is($num)) {
        $stmt = $pdo->prepare("DELETE FROM favorites WHERE num = :num");
        $stmt->execute([':num' => $num]);
        log_event('INFO', 'favorites.deleted', ['num' => $num]);
        return;
    }

    $stmt = $pdo->prepare("INSERT OR IGNORE INTO favorites (num) VALUES (:num)");
    $stmt->execute([':num' => $num]);
    log_event('INFO', 'favorites.inserted', ['num' => $num]);
}