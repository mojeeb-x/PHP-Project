<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();
if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Authentication required']); exit; }
$pdo = getPDO();
$userId = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare('SELECT user_id, full_name, email, phone, address, role, created_at FROM users WHERE user_id = :uid LIMIT 1');
$stmt->execute([':uid'=>$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) { http_response_code(404); echo json_encode(['error'=>'User not found']); exit; }

echo json_encode(['success'=>true,'user'=>$user]);
