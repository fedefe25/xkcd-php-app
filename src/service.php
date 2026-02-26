<?php
declare(strict_types=1);

require_once __DIR__ . '/xkcd_repo.php';

function latest_comic(): array {
    $latest = xkcd_fetch(null);
    $n = (int)($latest['num'] ?? 0);
    if ($n <= 0) {
        throw new Exception("XKCD did not return a valid comic number.");
    }
    return $latest;
}

function resolve_comic(?int $id, ?string $action, array $latest): array {
    $latestNum = (int)$latest['num'];
    $current = $id ?? $latestNum;

    if ($current < 1) throw new Exception("id cannot be < 1");
    if ($current > $latestNum) throw new Exception("id cannot be > $latestNum");

    $action = $action ? strtolower($action) : null;

    if ($action === 'prev') {
        if ($current === 1) throw new Exception('Comic not found (#0)');
        $current--;
    }

    if ($action === 'next') {
        if ($current === $latestNum) throw new Exception('Comic not found (#' . ($latestNum + 1) . ')');
        $current++;
    }

    if ($action === 'random') {
        $current = random_int(1, $latestNum);
    }

    return ($current === $latestNum)
        ? $latest
        : xkcd_fetch($current);
}