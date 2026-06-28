<?php
require_once '_auth.php';
$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: categories.php'); exit; }
$id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM categories WHERE category_id = :id');
    $stmt->execute([':id'=>$id]);
}
header('Location: categories.php');
exit;
