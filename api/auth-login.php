<?php
declare(strict_types=1);

require_once __DIR__ . '/../inc/bootstrap.php';

require_csrf();

$email = trim((string) ($_POST['email'] ?? ''));
$password = (string) ($_POST['password'] ?? '');

$stmt = $pdo->prepare('SELECT id, email, password, username FROM users WHERE email = :email LIMIT 1');
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

if (!$user) {
    json_response(['ok' => false, 'message' => 'Неверный e-mail или пароль.'], 401);
}

$hashInfo = password_get_info((string) $user['password']);
$valid = password_verify($password, (string) $user['password']);

if (!$valid && $hashInfo['algo'] === 0) {
    $valid = hash_equals((string) $user['password'], $password);
    if ($valid) {
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $update = $pdo->prepare('UPDATE users SET password = :password WHERE id = :id');
        $update->execute(['password' => $newHash, 'id' => $user['id']]);
    }
}

if (!$valid) {
    json_response(['ok' => false, 'message' => 'Неверный e-mail или пароль.'], 401);
}

session_regenerate_id(true);
$_SESSION['user'] = [
    'id' => (int) $user['id'],
    'email' => $user['email'],
    'username' => $user['username'],
];

json_response(['ok' => true, 'user' => $_SESSION['user']]);

