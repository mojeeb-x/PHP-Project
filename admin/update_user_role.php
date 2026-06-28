<?php
require_once 'admin/_auth.php';
$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: users.php'); exit; }
$user_id = !empty($_POST['user_id']) ? (int)$_POST['user_id'] : 0;
$role = ($_POST['role'] ?? 'customer');
if ($user_id) {
    $stmt = $pdo->prepare('UPDATE users SET role = :role WHERE user_id = :id');
    $stmt->execute([':role'=>$role,':id'=>$user_id]);
}
header('Location: users.php');
exit;
