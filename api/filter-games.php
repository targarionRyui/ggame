<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/bootstrap.php';

$filters = [
    'tags' => $_GET['tags'] ?? [],
    'min_price' => $_GET['min_price'] ?? '',
    'max_price' => $_GET['max_price'] ?? '',
    'sort' => $_GET['sort'] ?? 'popular',
];

if (!is_array($filters['tags'])) {
    $filters['tags'] = [$filters['tags']];
}

$page = (int) ($_GET['page'] ?? 1);
$result = query_games($pdo, $filters, $page, 6);
$html = '';

foreach ($result['items'] as $game) {
    $html .= render_game_card($game);
}

json_response([
    'ok' => true,
    'html' => $html,
    'count' => $result['total'],
    'page' => $result['page'],
    'has_more' => $result['has_more'],
]);

