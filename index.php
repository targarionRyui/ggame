<?php
declare(strict_types=1);

require_once __DIR__ . '/inc/bootstrap.php';

$page = (string) ($_GET['page'] ?? 'home');
$routes = [
    'home' => __DIR__ . '/pages/home.php',
    'game' => __DIR__ . '/pages/game.php',
    'cart' => __DIR__ . '/pages/cart.php',
];

if (!isset($routes[$page])) {
    http_response_code(404);
    $page = 'home';
}

$pageTitle = SITE_NAME;
require __DIR__ . '/inc/header.php';
require $routes[$page];
require __DIR__ . '/inc/footer.php';

