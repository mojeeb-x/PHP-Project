<?php
require_once '_auth.php';
$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: products.php'); exit; }
$id = !empty($_POST['product_id']) ? (int)$_POST['product_id'] : null;
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM products WHERE product_id = :id');
    $stmt->execute([':id'=>$id]);
}
header('Location: products.php');
exit;
