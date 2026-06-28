<?php
require_once 'admin/_auth.php';
$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: users.php'); exit; }
$user_id = !empty($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
if ($user_id) {
    // prevent deleting users with orders
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM orders WHERE user_id = :uid');
    $stmt->execute([':uid'=>$user_id]);
    if ($stmt->fetchColumn() > 0) {
        header('Location: users.php?error=has_orders'); exit;
    }
    $del = $pdo->prepare('DELETE FROM users WHERE user_id = :id');
    $del->execute([':id'=>$user_id]);
}
header('Location: users.php');
exit;
