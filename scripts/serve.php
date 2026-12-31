<?php
// 本地静态服务器（演示用，零依赖）。
// 用法：php -S 127.0.0.1:8123 scripts/serve.php

declare(strict_types=1);

$root = realpath(__DIR__ . '/..');
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
if ($path === '/') {
    $path = '/demo/index.html';
}

$rel = ltrim(str_replace('\\', '/', $path), '/');
$file = realpath($root . DIRECTORY_SEPARATOR . $rel);
if (
    $root === false
    || $file === false
    || !is_file($file)
    || !str_starts_with($file, $root . DIRECTORY_SEPARATOR)
) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: no-store');
    echo '404 ' . $rel;
    return true;
}

$types = [
    'html' => 'text/html; charset=utf-8',
    'js' => 'text/javascript; charset=utf-8',
    'mjs' => 'text/javascript; charset=utf-8',
    'css' => 'text/css; charset=utf-8',
    'svg' => 'image/svg+xml',
    'png' => 'image/png',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'json' => 'application/json; charset=utf-8',
    'map' => 'application/json; charset=utf-8',
    'ico' => 'image/x-icon',
];
$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));

header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
header('Cache-Control: no-store');
header('Content-Length: ' . filesize($file));
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
    readfile($file);
}
return true;
