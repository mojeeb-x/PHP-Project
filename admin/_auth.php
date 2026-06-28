<?php
// admin/_auth.php
require_once __DIR__ . '/../src/db.php';
session_start();
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: /login.html');
    exit;
}
