<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';

$pdo = getPDO();

// simple product listing endpoint
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$params = [];
$sql = "SELECT p.product_id, p.name, p.description, p.price, p.stock_quantity, p.image_url, c.name AS category FROM products p LEFT JOIN categories c ON p.category_id = c.category_id";
if ($search !== '') {
    $sql .= ' WHERE p.name LIKE :q OR p.description LIKE :q';
    $params[':q'] = "%$search%";
}
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['success'=>true,'products'=>$products]);
