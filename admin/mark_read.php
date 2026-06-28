<?php
require_once 'admin/_auth.php';
$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: messages.php'); exit; }
$id = !empty($_POST['message_id']) ? (int)$_POST['message_id'] : 0;
if ($id) {
    $stmt = $pdo->prepare('UPDATE contacts SET is_read = TRUE WHERE message_id = :id');
    $stmt->execute([':id'=>$id]);
}
header('Location: messages.php');
exit;
