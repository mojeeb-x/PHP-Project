<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../src/csrf.php';

echo json_encode(['csrf_token' => csrf_token()]);
