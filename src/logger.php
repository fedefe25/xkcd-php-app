<?php
declare(strict_types=1);

function log_event(string $level, string $event, array $ctx = []): void {
    $logDir = __DIR__ . '/../logs';
    if (!is_dir($logDir)) @mkdir($logDir, 0777, true);

    $line = [
        'ts' => gmdate('c'),
        'level' => $level,
        'event' => $event,
        'ctx' => $ctx,
    ];

    @file_put_contents(
        $logDir . '/app.log',
        json_encode($line, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL,
        FILE_APPEND
    );
}