<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';

if (!isset($_GET['id'])) {
    http_response_code(400);
    echo json_encode(['error'=>'Missing product id']);
    exit;
}
$id = (int)$_GET['id'];
$pdo = getPDO();
$stmt = $pdo->prepare('SELECT p.*, c.name AS category FROM products p LEFT JOIN categories c ON p.category_id = c.category_id WHERE p.product_id = :id LIMIT 1');
$stmt->execute([':id'=>$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    http_response_code(404);
    echo json_encode(['error'=>'Product not found']);
    exit;
}

echo json_encode(['success'=>true,'product'=>$product]);
