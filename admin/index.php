<?php
require_once '_auth.php';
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
    <ul>
      <li><a href="products.php">Manage Products</a></li>
      <li><a href="categories.php">Manage Categories</a></li>
      <li><a href="/api/logout.php">Logout</a></li>
    </ul>
  </main>
</body>
</html>
