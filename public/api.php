<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/logger.php';
require_once __DIR__ . '/../src/favorites_repo.php';

$requestId = bin2hex(random_bytes(6));
log_event('INFO', 'api.start', ['request_id' => $requestId, 'path' => '/api/favorites']);

try {
    $favorites = fav_list();

    http_response_code(200);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'request_id' => $requestId,
        'count' => count($favorites),
        'favorites' => $favorites,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);

} catch (Throwable $e) {
    log_event('ERROR', 'api.error', ['request_id' => $requestId, 'error' => $e->getMessage()]);
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'request_id' => $requestId,
        'error' => $e->getMessage(),
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
}