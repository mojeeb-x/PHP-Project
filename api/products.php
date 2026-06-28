<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';

$pdo = getPDO();
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) && $_GET['category'] !== '' ? (int)$_GET['category'] : null;
$sort = isset($_GET['sort']) ? $_GET['sort'] : '';

$params = [];
$sql = "SELECT p.product_id, p.name, p.description, p.price, p.stock_quantity, p.image_url, c.name AS category, p.created_at FROM products p LEFT JOIN categories c ON p.category_id = c.category_id";
$where = [];
if ($search !== '') {
    $where[] = '(p.name LIKE :q OR p.description LIKE :q)';
    $params[':q'] = "%$search%";
}
if ($category !== null) {
    $where[] = 'p.category_id = :cat';
    $params[':cat'] = $category;
}
if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);

if ($sort === 'low_high') $sql .= ' ORDER BY p.price ASC';
elseif ($sort === 'high_low') $sql .= ' ORDER BY p.price DESC';
else $sql .= ' ORDER BY p.created_at DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['success'=>true,'products'=>$products]);
