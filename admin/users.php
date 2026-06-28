<?php
require_once 'admin/_auth.php';
$pdo = getPDO();
$users = $pdo->query('SELECT user_id, full_name, email, role FROM users ORDER BY created_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manage Users - Woodrow Admin</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <main class="container">
    <h1>Users</h1>
    <table style="width:100%;border-collapse:collapse">
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($users as $u): ?>
        <tr style="border-top:1px solid #eee">
          <td><?=htmlspecialchars($u['user_id'])?></td>
          <td><?=htmlspecialchars($u['full_name'])?></td>
          <td><?=htmlspecialchars($u['email'])?></td>
          <td>
            <form method="POST" action="update_user_role.php">
              <input type="hidden" name="user_id" value="<?=htmlspecialchars($u['user_id'])?>">
              <select name="role">
                <option value="customer" <?=($u['role']=='customer')?'selected':''?>>Customer</option>
                <option value="admin" <?=($u['role']=='admin')?'selected':''?>>Admin</option>
              </select>
              <button class="btn" type="submit">Save</button>
            </form>
          </td>
          <td>
            <form method="POST" action="delete_user.php" onsubmit="return confirm('Delete user?');">
              <input type="hidden" name="user_id" value="<?=htmlspecialchars($u['user_id'])?>">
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
