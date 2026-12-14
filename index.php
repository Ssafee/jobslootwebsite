<?php

/**
 * Fallback when the host document root is this project folder.
 * The application front controller and assets live in public/.
 */
$publicDir = __DIR__ . DIRECTORY_SEPARATOR . 'public';
$uri = $_SERVER['PATH_INFO'] ?? parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$uri = rawurldecode((string) $uri);

if (str_starts_with($uri, '/index.php')) {
    $uri = substr($uri, strlen('/index.php')) ?: '/';
}

$relative = ltrim($uri, '/');

if ($relative !== '' && ! str_contains($relative, '..')) {
    $file = $publicDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relative);

    if (is_file($file)) {
        $types = [
            'css'   => 'text/css; charset=UTF-8',
            'js'    => 'text/javascript; charset=UTF-8',
            'webp'  => 'image/webp',
            'png'   => 'image/png',
            'jpg'   => 'image/jpeg',
            'jpeg'  => 'image/jpeg',
            'gif'   => 'image/gif',
            'ico'   => 'image/x-icon',
            'svg'   => 'image/svg+xml',
            'ttf'   => 'font/ttf',
            'txt'   => 'text/plain; charset=UTF-8',
            'html'  => 'text/html; charset=UTF-8',
        ];
        $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));

        if (isset($types[$extension])) {
            header('Content-Type: ' . $types[$extension]);
        }

        readfile($file);
        exit;
    }
}

require $publicDir . DIRECTORY_SEPARATOR . 'index.php';
