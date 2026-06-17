<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/bootstrap.php';

require_csrf();

$gameId = (int) ($_POST['game_id'] ?? 0);
$qty = (int) ($_POST['qty'] ?? 0);

update_cart_item($gameId, $qty);
$cart = get_cart($pdo);

json_response([
    'ok' => true,
    'cart_count' => cart_count(),
    'summary_count' => $cart['count'],
    'summary_total' => format_price($cart['total']),
]);

