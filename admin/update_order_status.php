<?php
require_once 'admin/_auth.php';
$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)($_POST['order_id'] ?? 0);
    $status = ($_POST['status'] ?? 'pending');
    if ($order_id) {
        $stmt = $pdo->prepare('UPDATE orders SET status = :s WHERE order_id = :id');
        $stmt->execute([':s'=>$status,':id'=>$order_id]);
    }
    header('Location: orders.php'); exit;
}
header('Location: orders.php');
