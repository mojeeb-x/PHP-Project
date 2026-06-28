<?php
require_once 'admin/_auth.php';
$pdo = getPDO();
$messages = $pdo->query('SELECT * FROM contacts ORDER BY submitted_at DESC')->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Messages - Woodrow Admin</title>
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <main class="container">
    <h1>Contact Messages</h1>
    <table style="width:100%;border-collapse:collapse">
      <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th><th>Read</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($messages as $m): ?>
        <tr style="border-top:1px solid #eee">
          <td><?=htmlspecialchars($m['message_id'])?></td>
          <td><?=htmlspecialchars($m['name'])?></td>
          <td><?=htmlspecialchars($m['email'])?></td>
          <td><?=htmlspecialchars($m['subject'])?></td>
          <td><?=nl2br(htmlspecialchars($m['message']))?></td>
          <td><?=htmlspecialchars($m['submitted_at'])?></td>
          <td><?= $m['is_read'] ? 'Yes' : 'No' ?></td>
          <td>
            <?php if (!$m['is_read']): ?>
            <form method="POST" action="mark_read.php"><input type="hidden" name="message_id" value="<?=htmlspecialchars($m['message_id'])?>"><button class="btn" type="submit">Mark Read</button></form>
            <?php endif; ?>
            <form method="POST" action="delete_message.php" onsubmit="return confirm('Delete message?');"><input type="hidden" name="message_id" value="<?=htmlspecialchars($m['message_id'])?>"><button class="btn" type="submit">Delete</button></form>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <p><a href="index.php">Back to Dashboard</a></p>
  </main>
</body>
</html>
