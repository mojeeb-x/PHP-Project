<?php
require_once '_auth.php';
$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: products.php'); exit; }

$id = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;
$name = trim($_POST['name'] ?? '');
description: $description = trim($_POST['description'] ?? '');
$price = (float)($_POST['price'] ?? 0);
$stock = (int)($_POST['stock_quantity'] ?? 0);
$image = trim($_POST['image_url'] ?? '');
$category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;

if (!$name) { header('Location: products.php?error=missing'); exit; }

if ($id) {
    $stmt = $pdo->prepare('UPDATE products SET name=:name, description=:desc, price=:price, stock_quantity=:stock, image_url=:img, category_id=:cat WHERE product_id = :id');
    $stmt->execute([':name'=>$name,':desc'=>$description,':price'=>$price,':stock'=>$stock,':img'=>$image,':cat'=>$category_id,':id'=>$id]);
} else {
    $stmt = $pdo->prepare('INSERT INTO products (name, description, price, stock_quantity, image_url, category_id) VALUES (:name, :desc, :price, :stock, :img, :cat)');
    $stmt->execute([':name'=>$name,':desc'=>$description,':price'=>$price,':stock'=>$stock,':img'=>$image,':cat'=>$category_id]);
}

header('Location: products.php');
exit;
