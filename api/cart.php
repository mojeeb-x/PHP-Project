<?php
// api/cart.php - updated to support merge action and CSRF validation
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/csrf.php';
session_start();
$pdo = getPDO();
$action = $_REQUEST['action'] ?? 'view';

// For POST actions validate CSRF
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
    if (!csrf_validate($token)) { http_response_code(403); echo json_encode(['error'=>'Invalid CSRF token']); exit; }
}

if ($action === 'view') {
    if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Authentication required']); exit; }
    $userId = (int)$_SESSION['user_id'];
    $stmt = $pdo->prepare('SELECT ci.cart_id, ci.quantity, p.product_id, p.name, p.price, p.image_url FROM cart_items ci JOIN products p ON ci.product_id = p.product_id WHERE ci.user_id = :uid');
    $stmt->execute([':uid'=>$userId]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success'=>true,'items'=>$items]);
    exit;
}

if ($action === 'add') {
    if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Authentication required']); exit; }
    $userId = (int)$_SESSION['user_id'];
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));
    if (!$product_id) { http_response_code(400); echo json_encode(['error'=>'product_id required']); exit; }
    $stmt = $pdo->prepare('SELECT stock_quantity FROM products WHERE product_id = :pid LIMIT 1');
    $stmt->execute([':pid'=>$product_id]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$p) { http_response_code(404); echo json_encode(['error'=>'Product not found']); exit; }
    if ($p['stock_quantity'] < $quantity) { http_response_code(400); echo json_encode(['error'=>'Insufficient stock']); exit; }
    $up = $pdo->prepare('INSERT INTO cart_items (user_id, product_id, quantity) VALUES (:uid, :pid, :qty) ON DUPLICATE KEY UPDATE quantity = quantity + :qty2');
    $up->execute([':uid'=>$userId,':pid'=>$product_id,':qty'=>$quantity,':qty2'=>$quantity]);
    echo json_encode(['success'=>true]);
    exit;
}

if ($action === 'remove') {
    if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Authentication required']); exit; }
    $userId = (int)$_SESSION['user_id'];
    $cart_id = (int)($_POST['cart_id'] ?? 0);
    if (!$cart_id) { http_response_code(400); echo json_encode(['error'=>'cart_id required']); exit; }
    $del = $pdo->prepare('DELETE FROM cart_items WHERE cart_id = :cid AND user_id = :uid');
    $del->execute([':cid'=>$cart_id,':uid'=>$userId]);
    echo json_encode(['success'=>true]);
    exit;
}

if ($action === 'update') {
    if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Authentication required']); exit; }
    $userId = (int)$_SESSION['user_id'];
    $cart_id = (int)($_POST['cart_id'] ?? 0);
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    if (!$cart_id) { http_response_code(400); echo json_encode(['error'=>'cart_id required']); exit; }
    $up = $pdo->prepare('UPDATE cart_items SET quantity = :qty WHERE cart_id = :cid AND user_id = :uid');
    $up->execute([':qty'=>$qty,':cid'=>$cart_id,':uid'=>$userId]);
    echo json_encode(['success'=>true]);
    exit;
}

if ($action === 'merge') {
    // Merge local cart items sent by client into the user's DB cart
    if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Authentication required']); exit; }
    $userId = (int)$_SESSION['user_id'];
    // Expect JSON payload in POST body or form param 'items'
    $items = [];
    $raw = file_get_contents('php://input');
    if ($raw) {
        $json = json_decode($raw, true);
        if (json_last_error() === JSON_ERROR_NONE && isset($json['items'])) $items = $json['items'];
    }
    if (!$items && isset($_POST['items'])) {
        $items = json_decode($_POST['items'], true) ?: [];
    }
    if (!$items) { echo json_encode(['success'=>true,'merged'=>0]); exit; }
    $merged = 0;
    $ins = $pdo->prepare('INSERT INTO cart_items (user_id, product_id, quantity) VALUES (:uid, :pid, :qty) ON DUPLICATE KEY UPDATE quantity = quantity + :qty2');
    foreach ($items as $it) {
        $pid = (int)($it['product_id'] ?? 0);
        $qty = max(1, (int)($it['quantity'] ?? 1));
        if (!$pid) continue;
        // check stock
        $stmt = $pdo->prepare('SELECT stock_quantity FROM products WHERE product_id = :pid LIMIT 1');
        $stmt->execute([':pid'=>$pid]);
        $p = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$p) continue;
        if ($p['stock_quantity'] < $qty) $qty = $p['stock_quantity'];
        $ins->execute([':uid'=>$userId,':pid'=>$pid,':qty'=>$qty,':qty2'=>$qty]);
        $merged++;
    }
    echo json_encode(['success'=>true,'merged'=>$merged]);
    exit;
}

http_response_code(400); echo json_encode(['error'=>'Unknown action']);
