<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$root = dirname(__DIR__);

if ($uri === '/admin' || $uri === '/admin/') {
    chdir($root . '/admin');
    require $root . '/admin/index.php';
} elseif (preg_match('#^/admin/([a-zA-Z0-9_-]+\.php)$#', $uri, $m) && file_exists($root . '/admin/' . $m[1])) {
    chdir($root . '/admin');
    require $root . '/admin/' . $m[1];
} else {
    chdir($root);
    require $root . '/index.php';
}
