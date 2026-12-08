<?php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

if (strpos($uri, '/Lab10Web') === 0) {
    $uri = substr($uri, strlen('/Lab10Web'));
}
if ($uri === '' || $uri === '/') {
    $uri = '/auth/login';
}

$filePath = __DIR__ . $uri;
if ($uri !== '/' && file_exists($filePath) && !is_dir($filePath)) {
    return false;
}

$_SERVER['PATH_INFO'] = $uri;
require __DIR__ . '/index.php';
