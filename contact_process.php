<?php
// contact_process.php - store messages into contacts table and redirect back
require_once __DIR__ . '/src/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if (!$name || !$email || !$message) {
    header('Location: contact.html?status=error');
    exit;
}
$pdo = getPDO();
$stmt = $pdo->prepare('INSERT INTO contacts (name, email, subject, message) VALUES (:name, :email, :subject, :message)');
$stmt->execute([':name'=>$name,':email'=>$email,':subject'=>$subject,':message'=>$message]);

header('Location: contact.html?status=ok');
exit;
