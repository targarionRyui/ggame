<?php
declare(strict_types=1);

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function asset(string $path): string
{
    return BASE_URL . '/assets/' . ltrim($path, '/');
}

function page_url(array $params = []): string
{
    return BASE_URL . '/index.php' . ($params ? '?' . http_build_query($params) : '');
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function require_csrf(): void
{
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? null;

    if (!verify_csrf(is_string($token) ? $token : null)) {
        json_response(['ok' => false, 'message' => 'Сессия устарела. Обновите страницу.'], 419);
    }
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function format_price(float|int|string $price): string
{
    return number_format((float) $price, 0, ',', ' ') . ' ₽';
}

function image_url(?string $file): string
{
    $file = $file ?: 'batman.ico';
    return asset('images/' . ltrim($file, '/'));
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function cart_count(): int
{
    return array_sum($_SESSION['cart'] ?? []);
}

function get_tags(PDO $pdo): array
{
    return $pdo->query('SELECT id, name FROM tags ORDER BY name ASC')->fetchAll();
}

function get_price_range(PDO $pdo): array
{
    $range = $pdo->query('SELECT MIN(price) AS min_price, MAX(price) AS max_price FROM games')->fetch();

    return [
        'min' => (int) floor((float) ($range['min_price'] ?? 0)),
        'max' => (int) ceil((float) ($range['max_price'] ?? 0)),
    ];
}

function game_select_sql(): string
{
    return "SELECT g.*,
        (SELECT m.media_url FROM media m WHERE m.id_game = g.id ORDER BY m.sort_order ASC, m.id ASC LIMIT 1) AS image,
        GROUP_CONCAT(DISTINCT t.name ORDER BY t.name SEPARATOR ', ') AS tags
        FROM games g
        LEFT JOIN game_tag gt ON gt.id_game = g.id
        LEFT JOIN tags t ON t.id = gt.id_tag";
}

function get_featured_games(PDO $pdo, int $limit = 5): array
{
    $stmt = $pdo->prepare(game_select_sql() . "
        WHERE g.is_feat = 1
        GROUP BY g.id
        ORDER BY (g.krating + g.prating * 10) DESC, g.id ASC
        LIMIT :limit");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

function get_game_media(PDO $pdo, int $gameId): array
{
    $stmt = $pdo->prepare('SELECT media_url, alt_text FROM media WHERE id_game = :id ORDER BY sort_order ASC, id ASC');
    $stmt->execute(['id' => $gameId]);

    return $stmt->fetchAll();
}

function get_game_by_slug(PDO $pdo, string $slug): ?array
{
    $stmt = $pdo->prepare(game_select_sql() . ' WHERE g.slug = :slug GROUP BY g.id LIMIT 1');
    $stmt->execute(['slug' => $slug]);
    $game = $stmt->fetch();

    if (!$game) {
        return null;
    }

    $game['media'] = get_game_media($pdo, (int) $game['id']);
    $tagStmt = $pdo->prepare('SELECT t.id, t.name FROM tags t INNER JOIN game_tag gt ON gt.id_tag = t.id WHERE gt.id_game = :id ORDER BY t.name');
    $tagStmt->execute(['id' => $game['id']]);
    $game['tag_list'] = $tagStmt->fetchAll();

    return $game;
}

function get_game_by_id(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare(game_select_sql() . ' WHERE g.id = :id GROUP BY g.id LIMIT 1');
    $stmt->execute(['id' => $id]);
    $game = $stmt->fetch();

    return $game ?: null;
}

function build_game_filters(array $filters, array &$params): string
{
    $where = ['1 = 1'];

    $tagIds = array_values(array_filter(array_map('intval', $filters['tags'] ?? []), static fn (int $id): bool => $id > 0));
    if ($tagIds) {
        $tagPlaceholders = [];
        foreach ($tagIds as $index => $tagId) {
            $key = ':tag' . $index;
            $tagPlaceholders[] = $key;
            $params[$key] = $tagId;
        }
        $params[':tag_count'] = count(array_unique($tagIds));
        $where[] = 'g.id IN (
            SELECT id_game FROM game_tag
            WHERE id_tag IN (' . implode(',', $tagPlaceholders) . ')
            GROUP BY id_game
            HAVING COUNT(DISTINCT id_tag) = :tag_count
        )';
    }

    if (($filters['min_price'] ?? '') !== '') {
        $where[] = 'g.price >= :min_price';
        $params[':min_price'] = (float) $filters['min_price'];
    }

    if (($filters['max_price'] ?? '') !== '') {
        $where[] = 'g.price <= :max_price';
        $params[':max_price'] = (float) $filters['max_price'];
    }

    return ' WHERE ' . implode(' AND ', $where);
}

function game_sort_sql(string $sort): string
{
    return match ($sort) {
        'price_desc' => 'g.price DESC, g.id ASC',
        'price_asc' => 'g.price ASC, g.id ASC',
        'title' => 'g.title ASC, g.id ASC',
        default => '(g.krating + g.prating * 10) DESC, g.id ASC',
    };
}

function query_games(PDO $pdo, array $filters = [], int $page = 1, int $limit = 6): array
{
    $page = max(1, $page);
    $limit = max(1, min(24, $limit));
    $offset = ($page - 1) * $limit;
    $params = [];
    $whereSql = build_game_filters($filters, $params);
    $sortSql = game_sort_sql((string) ($filters['sort'] ?? 'popular'));

    $countStmt = $pdo->prepare('SELECT COUNT(DISTINCT g.id) FROM games g' . $whereSql);
    foreach ($params as $key => $value) {
        $countStmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $countStmt->execute();
    $total = (int) $countStmt->fetchColumn();

    $stmt = $pdo->prepare(game_select_sql() . $whereSql . "
        GROUP BY g.id
        ORDER BY {$sortSql}
        LIMIT :limit OFFSET :offset");
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    return [
        'items' => $stmt->fetchAll(),
        'total' => $total,
        'page' => $page,
        'limit' => $limit,
        'has_more' => $offset + $limit < $total,
    ];
}

function get_cart(PDO $pdo): array
{
    $cart = $_SESSION['cart'] ?? [];
    $ids = array_values(array_filter(array_map('intval', array_keys($cart)), static fn (int $id): bool => $id > 0));

    if (!$ids) {
        return ['items' => [], 'total' => 0, 'count' => 0];
    }

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare(game_select_sql() . " WHERE g.id IN ({$placeholders}) GROUP BY g.id");
    $stmt->execute($ids);

    $items = [];
    $total = 0.0;
    foreach ($stmt->fetchAll() as $game) {
        $qty = max(1, (int) ($cart[(int) $game['id']] ?? 1));
        $game['qty'] = $qty;
        $game['line_total'] = (float) $game['price'] * $qty;
        $total += $game['line_total'];
        $items[] = $game;
    }

    return ['items' => $items, 'total' => $total, 'count' => array_sum($cart)];
}

function add_to_cart(int $gameId, int $qty = 1): void
{
    if ($gameId <= 0) {
        return;
    }

    $_SESSION['cart'] ??= [];
    $_SESSION['cart'][$gameId] = max(1, (int) ($_SESSION['cart'][$gameId] ?? 0) + $qty);
}

function update_cart_item(int $gameId, int $qty): void
{
    $_SESSION['cart'] ??= [];

    if ($qty <= 0) {
        unset($_SESSION['cart'][$gameId]);
        return;
    }

    $_SESSION['cart'][$gameId] = min(99, $qty);
}

function clear_cart(): void
{
    $_SESSION['cart'] = [];
}

