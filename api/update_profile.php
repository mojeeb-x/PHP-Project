<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit; }
$token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
if (!csrf_validate($token)) { http_response_code(403); echo json_encode(['error'=>'Invalid CSRF token']); exit; }

$pdo = getPDO();
if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Authentication required']); exit; }
$userId = (int)$_SESSION['user_id'];

// Return user's profile
$name = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');
if (!$name) { http_response_code(400); echo json_encode(['error'=>'Name required']); exit; }
$stmt = $pdo->prepare('UPDATE users SET full_name = :name, phone = :phone, address = :addr WHERE user_id = :uid');
$stmt->execute([':name'=>$name,':phone'=>$phone,':addr'=>$address,':uid'=>$userId]);

echo json_encode(['success'=>true]);
