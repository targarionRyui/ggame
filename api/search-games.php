<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/bootstrap.php';

$query = trim((string) ($_GET['q'] ?? ''));
if (strlen($query) < 2) {
    json_response(['ok' => true, 'items' => []]);
}

$stmt = $pdo->prepare("SELECT g.id, g.title, g.slug,
    (SELECT m.media_url FROM media m WHERE m.id_game = g.id ORDER BY m.sort_order ASC, m.id ASC LIMIT 1) AS image
    FROM games g
    WHERE g.title LIKE :query
    ORDER BY g.title ASC
    LIMIT 8");
$stmt->execute(['query' => '%' . $query . '%']);

json_response(['ok' => true, 'items' => $stmt->fetchAll()]);
