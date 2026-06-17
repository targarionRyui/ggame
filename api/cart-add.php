<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/bootstrap.php';

require_csrf();

$gameId = (int) ($_POST['game_id'] ?? 0);
$game = get_game_by_id($pdo, $gameId);

if (!$game) {
    json_response(['ok' => false, 'message' => 'Игра не найдена.'], 404);
}

add_to_cart($gameId);

json_response([
    'ok' => true,
    'message' => 'Игра добавлена в корзину.',
    'cart_count' => cart_count(),
]);

