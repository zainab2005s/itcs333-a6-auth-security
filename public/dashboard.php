<?php
declare(strict_types=1);
// ITCS333 A6 — protected dashboard.
require_once __DIR__ . '/../src/csrf.php';
session_start();

if (empty($_SESSION['user_id'])) {
    header('Location: login.php', true, 302);
    exit;
}
header('Cache-Control: no-store');
$name = (string) ($_SESSION['username'] ?? '');
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Dashboard</title></head>
<body>
  <h1>Dashboard</h1>
  <p>Welcome, <?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>.</p>
  <p><a href="logout.php">Logout</a></p>
</body></html>
