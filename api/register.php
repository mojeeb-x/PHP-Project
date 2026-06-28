<?php
// register.php (API)
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';

$method = $_SERVER['REQUEST_METHOD'];
if ($method !== 'POST') {
    http_response_code(405);
    echo json_encode(['error'=>'Method not allowed']);
    exit;
}

$input = $_POST;
$full_name = trim($input['full_name'] ?? '');
$email = trim($input['email'] ?? '');
$password = $input['password'] ?? '';
$address = trim($input['address'] ?? '');
$phone = trim($input['phone'] ?? '');

if (!$full_name || !$email || !$password) {
    http_response_code(400);
    echo json_encode(['error'=>'Missing required fields']);
    exit;
}

$pdo = getPDO();
// check existing
$stmt = $pdo->prepare('SELECT user_id FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email'=>$email]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['error'=>'Email already registered']);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$ins = $pdo->prepare('INSERT INTO users (full_name, email, password, phone, address, role) VALUES (:fn, :email, :pass, :phone, :address, :role)');
$ins->execute([':fn'=>$full_name,':email'=>$email,':pass'=>$hash,':phone'=>$phone,':address'=>$address,':role'=>'customer']);
$userId = $pdo->lastInsertId();

// auto-login
session_start();
$_SESSION['user_id'] = $userId;

echo json_encode(['success'=>true,'user_id'=>$userId]);
