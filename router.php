<?php

$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '');

header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; font-src 'self'; img-src 'self' data:; connect-src 'self'; frame-src 'none'; object-src 'none'; base-uri 'self'; form-action 'self'; frame-ancestors 'self';");
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
header_remove("X-Powered-By");
header("Server: ");

$filePath = __DIR__ . '/public' . $uri;

// Bloquer l'accès aux fichiers sensibles
$blocked = ['.htaccess', '.htpasswd', '.env', 'web.config'];
if (in_array(strtolower(basename($uri)), $blocked) || preg_match('/\/\./', $uri)) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}

// Fichier statique réel (pas un dossier) : on le sert nous-mêmes avec les headers
if ($uri !== '/' && is_file($filePath)) {
    $mimes = [
        'css'   => 'text/css',
        'js'    => 'application/javascript',
        'mjs'   => 'application/javascript',
        'png'   => 'image/png',
        'jpg'   => 'image/jpeg',
        'jpeg'  => 'image/jpeg',
        'gif'   => 'image/gif',
        'svg'   => 'image/svg+xml',
        'ico'   => 'image/x-icon',
        'woff'  => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf'   => 'font/ttf',
        'map'   => 'application/json',
    ];
    $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
    }
    readfile($filePath);
    return true;
}

// Dossier ou route inconnue : tout passe par Laravel (qui gère le 404 avec ses headers)
require_once __DIR__ . '/public/index.php';
