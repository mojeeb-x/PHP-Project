<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();
if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Authentication required']); exit; }
$pdo = getPDO();
$userId = (int)$_SESSION['user_id'];

// list orders for this user
$stmt = $pdo->prepare('SELECT order_id, order_date, total_amount, status FROM orders WHERE user_id = :uid ORDER BY order_date DESC');
$stmt->execute([':uid'=>$userId]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['success'=>true,'orders'=>$orders]);
