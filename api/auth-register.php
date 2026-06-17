<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/bootstrap.php';

require_csrf();

$username = trim((string) ($_POST['username'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

if (strlen($username) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
    json_response(['ok' => false, 'message' => 'Проверьте имя, e-mail и пароль.'], 422);
}

$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare('INSERT INTO users (email, password, username) VALUES (:email, :password, :username)');
    $stmt->execute([
        'email' => $email,
        'password' => $hash,
        'username' => $username,
    ]);
} catch (PDOException $exception) {
    json_response(['ok' => false, 'message' => 'Пользователь с таким e-mail уже существует.'], 409);
}

session_regenerate_id(true);
$_SESSION['user'] = [
    'id' => (int) $pdo->lastInsertId(),
    'email' => $email,
    'username' => $username,
];

json_response(['ok' => true, 'user' => $_SESSION['user']]);
