<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/bootstrap.php';

require_csrf();
clear_cart();

json_response([
    'ok' => true,
    'message' => 'Заказ оформлен.',
    'cart_count' => 0,
]);

