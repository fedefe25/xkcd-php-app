<?php
declare(strict_types=1);

require_once __DIR__ . '/logger.php';

function xkcd_fetch(?int $num = null): array {
    $url = $num ? "https://xkcd.com/$num/info.0.json" : "https://xkcd.com/info.0.json";
    //log_event('DEBUG', 'xkcd.fetch', ['url' => $url]);

    $ctx = stream_context_create([
        'http' => [
            'timeout' => 6,
            'header' => "User-Agent: xkcd-php-app/1.0\r\n",
        ],
    ]);

    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) {
        throw new Exception('Could not connect to XKCD (timeout/network error).');
    }

    $data = json_decode($raw, true);
    if (!is_array($data)) {
        if ($num !== null) throw new Exception("Comic not found (#$num).");
        throw new Exception('Invalid response from XKCD.');
    }

    return $data;
}