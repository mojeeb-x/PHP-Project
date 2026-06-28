<?php
require_once '_auth.php';
$pdo = getPDO();
$stmt = $pdo->query('SELECT p.product_id, p.name, p.price, p.stock_quantity, p.image_url, c.name AS category FROM products p LEFT JOIN categories c ON p.category_id = c.category_id ORDER BY p.created_at DESC');
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Products - Woodrow Admin</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <main class="container">
    <h1>Products</h1>
    <p><a class="btn" href="product_edit.php">Add New Product</a> <a href="index.php">Back to Dashboard</a></p>
    <table style="width:100%;border-collapse:collapse">
      <thead>
        <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Image</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
        <tr style="border-top:1px solid #eee">
          <td><?=htmlspecialchars($p['product_id'])?></td>
          <td><?=htmlspecialchars($p['name'])?></td>
          <td><?=htmlspecialchars($p['category'] ?? '')?></td>
          <td>$<?=number_format($p['price'],2)?></td>
          <td><?=htmlspecialchars($p['stock_quantity'])?></td>
          <td><?=htmlspecialchars($p['image_url'])?></td>
          <td>
            <a class="btn" href="product_edit.php?id=<?=urlencode($p['product_id'])?>">Edit</a>
            <form style="display:inline" method="POST" action="delete_product.php" onsubmit="return confirm('Delete product?');">
              <input type="hidden" name="product_id" value="<?=htmlspecialchars($p['product_id'])?>">
              <button class="btn" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>
</body>
</html>
