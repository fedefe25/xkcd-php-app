<?php
declare(strict_types=1);

require_once __DIR__ . '/xkcd_repo.php';

function latest_comic_num(): int {
    $latest = xkcd_fetch(null);
    $n = (int)($latest['num'] ?? 0);
    if ($n <= 0) throw new Exception('XKCD did not return a valid comic number.');
    return $n;
}

function resolve_comic(?int $id, ?string $action, int $latest): array {
    $current = $id ?? $latest;

    if ($current < 1) throw new Exception('id cannot be less than 1.');
    if ($current > $latest) throw new Exception("id cannot be greater than $latest (latest).");

    $action = $action ? strtolower($action) : null;
    if ($action === 'prev') $current = max(1, $current - 1);
    if ($action === 'next') $current = min($latest, $current + 1);
    if ($action === 'random') $current = random_int(1, $latest);

    return ($current === $latest) ? xkcd_fetch(null) : xkcd_fetch($current);
}