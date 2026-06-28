<?php
require_once 'admin/_auth.php';
$pdo = getPDO();
$stmt = $pdo->query('SELECT o.order_id, o.order_date, o.total_amount, o.status, u.full_name FROM orders o LEFT JOIN users u ON o.user_id = u.user_id ORDER BY o.order_date DESC');
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Orders - Woodrow Admin</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <main class="container">
    <h1>Orders</h1>
    <table style="width:100%;border-collapse:collapse">
      <thead><tr><th>Order ID</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($orders as $o): ?>
        <tr style="border-top:1px solid #eee">
          <td><?=htmlspecialchars($o['order_id'])?></td>
          <td><?=htmlspecialchars($o['full_name'])?></td>
          <td><?=htmlspecialchars($o['order_date'])?></td>
          <td>$<?=number_format($o['total_amount'],2)?></td>
          <td>
            <form method="POST" action="update_order_status.php">
              <input type="hidden" name="order_id" value="<?=htmlspecialchars($o['order_id'])?>">
              <select name="status">
                <?php foreach(['pending','paid','shipped','delivered','cancelled'] as $s): ?>
                <option value="<?=$s?>" <?=($o['status']==$s)?'selected':''?>><?=htmlspecialchars(ucfirst($s))?></option>
                <?php endforeach; ?>
              </select>
              <button class="btn" type="submit">Update</button>
            </form>
          </td>
          <td><a class="btn" href="order_view.php?order_id=<?=urlencode($o['order_id'])?>">View</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p><a href="index.php">Back to Dashboard</a></p>
  </main>
</body>
</html>
