<?php
declare(strict_types=1);
// ITCS333 A6 — registration page.
require_once __DIR__ . '/../src/users.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token    = $_POST['csrf_token'] ?? null;
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!is_string($token) || !csrf_validate($token)) {
        http_response_code(403);
        exit('Invalid or missing CSRF token.');
    }

    $username = is_string($username) ? trim($username) : '';
    $password = is_string($password) ? $password : '';

    if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $username)) {
        http_response_code(400);
        $error = 'Username must be 3-50 letters, digits or underscores.';
    } elseif (strlen($password) < 8) {
        http_response_code(400);
        $error = 'Password must be at least 8 characters.';
    } elseif (!user_create($username, $password)) { // hashes with password_hash()
        http_response_code(409);
        $error = 'That username is already taken.';
    } else {
        header('Location: login.php', true, 302);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Register</title></head>
<body>
  <h1>Register</h1>
  <?php if ($error !== ''): ?>
    <p style="color:red"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>
  <form method="post" action="register.php">
    <?= csrf_field() ?>
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required minlength="8"></label><br>
    <button type="submit">Register</button>
  </form>
  <p><a href="login.php">Already registered? Log in</a></p>
</body></html>
