<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';
session_start();
if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Authentication required']); exit; }
$pdo = getPDO();
$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;
if (!$order_id) { http_response_code(400); echo json_encode(['error'=>'order_id required']); exit; }
// ensure order belongs to user
$stmt = $pdo->prepare('SELECT * FROM orders WHERE order_id = :oid AND user_id = :uid LIMIT 1');
$stmt->execute([':oid'=>$order_id,':uid'=>$_SESSION['user_id']]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$order) { http_response_code(404); echo json_encode(['error'=>'Order not found']); exit; }

$stmt = $pdo->prepare('SELECT oi.order_item_id, oi.product_id, oi.quantity, oi.unit_price, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.product_id WHERE oi.order_id = :oid');
$stmt->execute([':oid'=>$order_id]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['success'=>true,'order'=>$order,'items'=>$items]);
