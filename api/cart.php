<?php
// cart.php - simple cart API (requires login)
header('Content-Type: application/json');
require_once __DIR__ . '/../src/db.php';
session_start();
if (empty($_SESSION['user_id'])) { http_response_code(401); echo json_encode(['error'=>'Authentication required']); exit; }
$userId = (int)$_SESSION['user_id'];
$pdo = getPDO();
$action = $_REQUEST['action'] ?? 'view';

if ($action === 'view') {
    $stmt = $pdo->prepare('SELECT ci.cart_id, ci.quantity, p.product_id, p.name, p.price, p.image_url FROM cart_items ci JOIN products p ON ci.product_id = p.product_id WHERE ci.user_id = :uid');
    $stmt->execute([':uid'=>$userId]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success'=>true,'items'=>$items]);
    exit;
}

if ($action === 'add') {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $quantity = max(1, (int)($_POST['quantity'] ?? 1));
    if (!$product_id) { http_response_code(400); echo json_encode(['error'=>'product_id required']); exit; }

    // check stock
    $stmt = $pdo->prepare('SELECT stock_quantity FROM products WHERE product_id = :pid LIMIT 1');
    $stmt->execute([':pid'=>$product_id]);
    $p = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$p) { http_response_code(404); echo json_encode(['error'=>'Product not found']); exit; }
    if ($p['stock_quantity'] < $quantity) { http_response_code(400); echo json_encode(['error'=>'Insufficient stock']); exit; }

    // insert or update
    $up = $pdo->prepare('INSERT INTO cart_items (user_id, product_id, quantity) VALUES (:uid, :pid, :qty) ON DUPLICATE KEY UPDATE quantity = quantity + :qty2');
    $up->execute([':uid'=>$userId,':pid'=>$product_id,':qty'=>$quantity,':qty2'=>$quantity]);
    echo json_encode(['success'=>true]);
    exit;
}

if ($action === 'remove') {
    $cart_id = (int)($_POST['cart_id'] ?? 0);
    if (!$cart_id) { http_response_code(400); echo json_encode(['error'=>'cart_id required']); exit; }
    $del = $pdo->prepare('DELETE FROM cart_items WHERE cart_id = :cid AND user_id = :uid');
    $del->execute([':cid'=>$cart_id,':uid'=>$userId]);
    echo json_encode(['success'=>true]);
    exit;
}

if ($action === 'update') {
    $cart_id = (int)($_POST['cart_id'] ?? 0);
    $qty = max(1, (int)($_POST['quantity'] ?? 1));
    if (!$cart_id) { http_response_code(400); echo json_encode(['error'=>'cart_id required']); exit; }
    $up = $pdo->prepare('UPDATE cart_items SET quantity = :qty WHERE cart_id = :cid AND user_id = :uid');
    $up->execute([':qty'=>$qty,':cid'=>$cart_id,':uid'=>$userId]);
    echo json_encode(['success'=>true]);
    exit;
}

http_response_code(400); echo json_encode(['error'=>'Unknown action']);
