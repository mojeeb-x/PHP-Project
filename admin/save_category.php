<?php
require_once '_auth.php';
$pdo = getPDO();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: categories.php'); exit; }
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
if (!$name) { header('Location: categories.php?error=missing'); exit; }
$stmt = $pdo->prepare('INSERT INTO categories (name, description) VALUES (:name, :desc)');
$stmt->execute([':name'=>$name,':desc'=>$description]);
header('Location: categories.php');
exit;
