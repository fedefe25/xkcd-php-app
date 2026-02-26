<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/logger.php';
require_once __DIR__ . '/../src/service.php';
require_once __DIR__ . '/../src/favorites_repo.php';

$requestId = bin2hex(random_bytes(6));
log_event('INFO', 'request.start', ['request_id' => $requestId, 'path' => '/', 'query' => $_GET]);

try {
    $latestComic = latest_comic();
    $latest = (int)$latestComic['num'];

    $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
    $action = $_GET['action'] ?? null;

    if (isset($_GET['favorite'])) {
        $num = (int)$_GET['favorite'];
        if ($num < 1) throw new Exception('Invalid favorite number.');
        fav_toggle($num);

        $redirect = $id ? "/?id=$id" : "/";
        header("Location: $redirect");
        exit;
    }

    $comic = resolve_comic($id, $action, $latestComic);
    $isFavorite = fav_is((int)$comic['num']);

    http_response_code(200);

} catch (Throwable $e) {
    log_event('ERROR', 'request.error', ['request_id' => $requestId, 'error' => $e->getMessage()]);
    http_response_code(400);
    $error = $e->getMessage();
}

log_event('INFO', 'request.end', ['request_id' => $requestId]);

?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>XKCD PHP App</title>
    <style>
        body { font-family: system-ui, Arial; margin: 24px; max-width: 960px; }
        .bar { display:flex; gap:10px; flex-wrap: wrap; margin: 12px 0; }
        .btn { padding:8px 12px; border:1px solid #ccc; border-radius:8px; text-decoration:none; color:#111; }
        .btn:hover { background:#f4f4f4; }
        .muted { color:#666; font-size:14px; }
        img { max-width: 100%; height:auto; }
        .card { border:1px solid #ddd; border-radius:10px; padding:14px; }
        .danger { color:#b00020; }
        input { padding:8px; border-radius:8px; border:1px solid #ccc; width:140px; }
        code { background:#f6f6f6; padding:2px 6px; border-radius:6px; }
    </style>
</head>
<body>

<?php if (!empty($error)): ?>
    <div class="card">
        <h2 class="danger">Error</h2>
        <p><?= htmlspecialchars($error) ?></p>
        <div class="bar">
            <a class="btn" href="/">Back</a>
            <a class="btn" href="/api.php">Get Favorites</a>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="muted">
            <strong>#<?= (int)$comic['num'] ?></strong>
            • Date: <?= htmlspecialchars($comic['year'].'-'.str_pad((string)$comic['month'],2,'0',STR_PAD_LEFT).'-'.str_pad((string)$comic['day'],2,'0',STR_PAD_LEFT)) ?>
        </div>

        <h2><?= htmlspecialchars((string)$comic['title']) ?></h2>

        <figure>
            <img src="<?= htmlspecialchars((string)$comic['img']) ?>" alt="<?= htmlspecialchars((string)($comic['alt'] ?? '')) ?>">
            <figcaption class="muted">Alt: <?= htmlspecialchars((string)($comic['alt'] ?? '')) ?></figcaption>
        </figure>

        <div class="bar">
            <a class="btn" href="/?id=<?= (int)$comic['num'] ?>&action=prev">Previous</a>
            <a class="btn" href="/?id=<?= (int)$comic['num'] ?>&action=next">Next</a>
            <a class="btn" href="/?action=random">Random</a>
            <a class="btn" href="/?id=<?= (int)$comic['num'] ?>&favorite=<?= (int)$comic['num'] ?>">
                <?= $isFavorite ? '★ Unfavorite' : '☆ Favorite' ?>
            </a>
            <a class="btn" href="/api.php" target="_blank">Get Favorites</a>
        </div>

        <form method="get" class="bar">
            <label>Go to number:
                <input type="number" name="id" min="1" max="<?= (int)$latest ?>" placeholder="25">
            </label>
            <button class="btn" type="submit">Go</button>
        </form>
    </div>

    <p class="muted">request_id: <code><?= htmlspecialchars($requestId) ?></code></p>
<?php endif; ?>

</body>
</html>