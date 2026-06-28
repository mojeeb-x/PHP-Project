<?php
require_once 'admin/_auth.php';
$pdo = getPDO();
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
if (!$order_id) { header('Location: orders.php'); exit; }
$stmt = $pdo->prepare('SELECT o.*, u.full_name, u.email FROM orders o LEFT JOIN users u ON o.user_id = u.user_id WHERE o.order_id = :id LIMIT 1');
$stmt->execute([':id'=>$order_id]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
$items = [];
if ($order) {
    $stmt = $pdo->prepare('SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.product_id WHERE oi.order_id = :id');
    $stmt->execute([':id'=>$order_id]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Order #<?=htmlspecialchars($order_id)?> - Woodrow Admin</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <main class="container">
    <h1>Order #<?=htmlspecialchars($order_id)?></h1>
    <?php if (!$order): ?>
      <p>Order not found.</p>
    <?php else: ?>
      <p>Customer: <?=htmlspecialchars($order['full_name'] ?? '')?> (<?=htmlspecialchars($order['email'] ?? '')?>)</p>
      <p>Date: <?=htmlspecialchars($order['order_date'])?></p>
      <p>Total: $<?=number_format($order['total_amount'],2)?></p>
      <p>Status: <?=htmlspecialchars($order['status'])?></p>
      <h3>Items</h3>
      <table style="width:100%;border-collapse:collapse">
        <thead><tr><th>Product</th><th>Qty</th><th>Unit Price</th></tr></thead>
        <tbody>
          <?php foreach ($items as $it): ?>
          <tr style="border-top:1px solid #eee">
            <td><?=htmlspecialchars($it['name'] ?? '')?></td>
            <td><?=htmlspecialchars($it['quantity'])?></td>
            <td>$<?=number_format($it['unit_price'],2)?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
    <p><a href="orders.php">Back to Orders</a></p>
  </main>
</body>
</html>
