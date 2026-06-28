<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';

$pdo = getPDO();
$stmt = $pdo->query('SELECT category_id, name FROM categories ORDER BY name');
$cats = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['success'=>true,'categories'=>$cats]);
