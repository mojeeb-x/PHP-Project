<?php
require_once '_auth.php';
$pdo = getPDO();
$categories = $pdo->query('SELECT * FROM categories ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Categories - Woodrow Admin</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <main class="container">
    <h1>Categories</h1>
    <form method="POST" action="save_category.php">
      <div class="form-group"><label>Name</label><input name="name" required></div>
      <div class="form-group"><label>Description</label><textarea name="description"></textarea></div>
      <button class="btn" type="submit">Add Category</button>
    </form>
    <hr>
    <table style="width:100%;border-collapse:collapse">
      <thead><tr><th>ID</th><th>Name</th><th>Description</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($categories as $c): ?>
        <tr style="border-top:1px solid #eee">
          <td><?=htmlspecialchars($c['category_id'])?></td>
          <td><?=htmlspecialchars($c['name'])?></td>
          <td><?=htmlspecialchars($c['description'])?></td>
          <td>
            <form style="display:inline" method="POST" action="delete_category.php" onsubmit="return confirm('Delete category?');">
              <input type="hidden" name="category_id" value="<?=htmlspecialchars($c['category_id'])?>">
              <button class="btn" type="submit">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p><a href="index.php">Back to Dashboard</a></p>
  </main>
</body>
</html>
