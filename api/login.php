<?php
// login.php (API)
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); echo json_encode(['error'=>'Method not allowed']); exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
if (!$email || !$password) { http_response_code(400); echo json_encode(['error'=>'Missing credentials']); exit; }

$pdo = getPDO();
$stmt = $pdo->prepare('SELECT user_id, password, role FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email'=>$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user || !password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(['error'=>'Invalid credentials']);
    exit;
}

session_start();
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['role'] = $user['role'];

echo json_encode(['success'=>true,'user_id'=>$user['user_id'],'role'=>$user['role']]);
