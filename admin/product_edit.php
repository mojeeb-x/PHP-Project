<?php
require_once '_auth.php';
$pdo = getPDO();
$categories = $pdo->query('SELECT category_id, name FROM categories ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
$product = null;
if (!empty($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE product_id = :id LIMIT 1');
    $stmt->execute([':id' => (int)$_GET['id']]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $product ? 'Edit' : 'Add' ?> Product - Woodrow Admin</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <main class="container">
    <h1><?= $product ? 'Edit' : 'Add' ?> Product</h1>
    <form method="POST" action="save_product.php">
      <?php if ($product): ?><input type="hidden" name="product_id" value="<?=htmlspecialchars($product['product_id'])?>"><?php endif; ?>
      <div class="form-group">
        <label>Name</label>
        <input name="name" required value="<?=htmlspecialchars($product['name'] ?? '')?>">
      </div>
      <div class="form-group">
        <label>Description</label>
        <textarea name="description"><?=htmlspecialchars($product['description'] ?? '')?></textarea>
      </div>
      <div class="form-group">
        <label>Price</label>
        <input name="price" type="number" step="0.01" required value="<?=htmlspecialchars($product['price'] ?? '')?>">
      </div>
      <div class="form-group">
        <label>Stock Quantity</label>
        <input name="stock_quantity" type="number" step="1" required value="<?=htmlspecialchars($product['stock_quantity'] ?? '0')?>">
      </div>
      <div class="form-group">
        <label>Image URL (path)</label>
        <input name="image_url" value="<?=htmlspecialchars($product['image_url'] ?? '')?>">
      </div>
      <div class="form-group">
        <label>Category</label>
        <select name="category_id">
          <option value="">-- None --</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?=htmlspecialchars($c['category_id'])?>" <?= ($product && $product['category_id']==$c['category_id']) ? 'selected' : '' ?>><?=htmlspecialchars($c['name'])?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="btn" type="submit">Save</button>
      <a href="products.php">Cancel</a>
    </form>
  </main>
</body>
</html>
