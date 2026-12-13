<?php
declare(strict_types=1);
// ITCS333 A6 — login page.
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

    $user = user_find($username);
    // Always run password_verify so unknown users cost the same as wrong passwords.
    $hash = $user['password_hash'] ?? password_hash('dummy-password', PASSWORD_DEFAULT);
    $ok   = password_verify($password, $hash);

    if ($user !== null && $ok) {
        session_regenerate_id(true);               // prevent session fixation
        $_SESSION['user_id']  = (int) $user['id'];
        $_SESSION['username'] = (string) $user['username'];
        unset($_SESSION['csrf_token']);            // new token for the new session
        header('Location: dashboard.php', true, 302);
        exit;
    }

    http_response_code(401);
    $error = 'Invalid username or password.';      // generic on purpose
}
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Login</title></head>
<body>
  <h1>Login</h1>
  <?php if ($error !== ''): ?>
    <p style="color:red"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
  <?php endif; ?>
  <form method="post" action="login.php">
    <?= csrf_field() ?>
    <label>Username <input name="username" required></label><br>
    <label>Password <input type="password" name="password" required></label><br>
    <button type="submit">Login</button>
  </form>
  <p><a href="register.php">Create an account</a></p>
</body></html>
