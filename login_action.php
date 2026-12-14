<?php
declare(strict_types=1);

require_once 'helpers.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$users = \Dfp40443\load_users(__DIR__ . '/users.php');

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

if (
    isset($users[$email]) &&
    password_verify($password, $users[$email]['password_hash'])
) {
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'email' => $email,
        'name' => $users[$email]['name']
    ];

    $_SESSION['last_activity'] = time();

    header('Location: dashboard.php');
    exit;
}

$_SESSION['login_error'] = 'Email atau password tidak betul.';

header('Location: login.php?error=1');
exit;