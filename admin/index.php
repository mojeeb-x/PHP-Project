<?php
require_once 'admin/_auth.php';
$pdo = getPDO();
// counts
$totalProducts = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$totalOrders = $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn();
$totalUsers = $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$unreadMessages = $pdo->query('SELECT COUNT(*) FROM contacts WHERE is_read = FALSE')->fetchColumn();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Woodrow Admin Dashboard</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <main class="container">
    <h1>Admin Dashboard</h1>
    <div class="dashboard-cards">
      <div class="card">Total Products: <?=htmlspecialchars($totalProducts)?></div>
      <div class="card">Total Orders: <?=htmlspecialchars($totalOrders)?></div>
      <div class="card">Total Users: <?=htmlspecialchars($totalUsers)?></div>
      <div class="card">Unread Messages: <?=htmlspecialchars($unreadMessages)?></div>
    </div>
    <ul>
      <li><a href="products.php">Manage Products</a></li>
      <li><a href="categories.php">Manage Categories</a></li>
      <li><a href="orders.php">Manage Orders</a></li>
      <li><a href="users.php">Manage Users</a></li>
      <li><a href="messages.php">Messages</a></li>
      <li><a href="/api/logout.php">Logout</a></li>
    </ul>
  </main>
</body>
</html>
