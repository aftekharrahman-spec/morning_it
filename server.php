<?php

/**
 * Laravel - A PHP Framework For Web Artisans
 * Emulates Apache's mod_rewrite functionality for PHP's built-in web server.
 * Handles both root execution and docroot execution.
 */

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

$publicPath = __DIR__ . '/public';
$publicFile = $publicPath . $uri;

// If the requested URI is a real static file in /public/
if ($uri !== '/' && file_exists($publicFile) && !is_dir($publicFile)) {
    // If the server was launched with -t public, let PHP's engine serve it natively
    if (isset($_SERVER['DOCUMENT_ROOT']) && realpath($_SERVER['DOCUMENT_ROOT']) === realpath($publicPath)) {
        return false;
    }

    // Otherwise (launched from root directory), stream the static file directly:
    $mimeTypes = [
        'css'  => 'text/css',
        'js'   => 'text/javascript',
        'json' => 'application/json',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'webp' => 'image/webp',
        'svg'  => 'image/svg+xml',
        'ico'  => 'image/x-icon',
        'mp4'  => 'video/mp4',
        'webm' => 'video/webm',
        'woff' => 'font/woff',
        'woff2'=> 'font/woff2',
        'ttf'  => 'font/ttf',
        'eot'  => 'application/vnd.ms-fontobject',
        'pdf'  => 'application/pdf',
    ];

    $ext = strtolower(pathinfo($publicFile, PATHINFO_EXTENSION));
    $contentType = $mimeTypes[$ext] ?? (function_exists('mime_content_type') ? mime_content_type($publicFile) : null) ?: 'application/octet-stream';

    header('Content-Type: ' . $contentType);
    header('Content-Length: ' . filesize($publicFile));
    header('Cache-Control: public, max-age=3600');
    readfile($publicFile);
    exit;
}

// Emulate mod_rewrite by directing all non-static requests to public/index.php
require_once $publicPath . '/index.php';
