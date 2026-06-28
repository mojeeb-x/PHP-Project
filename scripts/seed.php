<?php
/**
 * CLI seed script. Run: php scripts/seed.php
 * It will create the database, run migrations/migrations/schema.sql and insert seed data.
 */
require_once __DIR__ . '/../config.php';

$root = dirname(__DIR__);
$schemaFile = $root . '/migrations/schema.sql';
if (!file_exists($schemaFile)) {
    echo "migrations/schema.sql not found\n";
    exit(1);
}

try {
    // connect to MySQL without db to create database
    $dsn = sprintf('mysql:host=%s;charset=utf8mb4', DB_HOST);
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $schema = file_get_contents($schemaFile);
    // split statements by ;\n for simplicity
    $statements = array_filter(array_map('trim', explode(";\n", $schema)));
    foreach ($statements as $stmt) {
        $pdo->exec($stmt);
    }

    echo "Schema applied.\n";

    // connect to the created database
    $dsnDb = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', DB_HOST, DB_NAME);
    $db = new PDO($dsnDb, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // seed categories
    $categories = [
        ['name'=>'Living Room','description'=>'Sofas, coffee tables and living area furniture'],
        ['name'=>'Bedroom','description'=>'Beds, wardrobes and bedroom sets'],
        ['name'=>'Office','description'=>'Desks and office furniture'],
        ['name'=>'Dining','description'=>'Dining tables and chairs'],
    ];
    $stmt = $db->prepare('INSERT IGNORE INTO categories (name, description) VALUES (?, ?)');
    foreach ($categories as $c) $stmt->execute([$c['name'],$c['description']]);

    // seed products (6 sample products)
    $products = [
        ['name'=>'Royal Sofa Set','description'=>'Elegant royal sofa set, premium upholstery.','price'=>3500.00,'stock'=>3,'image_url'=>'images/sofa_royal.jpg','category'=>'Living Room'],
        ['name'=>'Wooden Dining Table','description'=>'Solid wood dining table.','price'=>1200.00,'stock'=>10,'image_url'=>'images/dining_table.jpg','category'=>'Dining'],
        ['name'=>'Double Bed','description'=>'Comfortable double bed with mattress support.','price'=>2800.00,'stock'=>5,'image_url'=>'images/double_bed.jpg','category'=>'Bedroom'],
        ['name'=>'Wardrobe','description'=>'Spacious wardrobe with multiple compartments.','price'=>1950.00,'stock'=>4,'image_url'=>'images/wardrobe.jpg','category'=>'Bedroom'],
        ['name'=>'Relax Chair','description'=>'Velvet relaxation chair.','price'=>450.00,'stock'=>15,'image_url'=>'images/relax_chair.jpg','category'=>'Living Room'],
        ['name'=>'Classic Wooden Desk','description'=>'Classic wooden office desk.','price'=>850.00,'stock'=>8,'image_url'=>'images/wooden_desk.jpg','category'=>'Office'],
    ];

    $getCat = $db->prepare('SELECT category_id FROM categories WHERE name = ? LIMIT 1');
    $insProd = $db->prepare('INSERT INTO products (name, description, price, stock_quantity, image_url, category_id) VALUES (?, ?, ?, ?, ?, ?)');
    foreach ($products as $p) {
        $getCat->execute([$p['category']]);
        $cat = $getCat->fetch(PDO::FETCH_ASSOC);
        $catId = $cat ? $cat['category_id'] : null;
        $insProd->execute([$p['name'],$p['description'],$p['price'],$p['stock'],$p['image_url'],$catId]);
    }

    // create admin user
    $adminEmail = 'admin@example.com';
    $adminPassword = 'Admin@123'; // PLEASE CHANGE AFTER FIRST LOGIN
    $hash = password_hash($adminPassword, PASSWORD_DEFAULT);
    $insUser = $db->prepare('INSERT IGNORE INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)');
    $insUser->execute(['Admin User', $adminEmail, $hash, 'admin']);

    echo "Seeding complete. Admin user: $adminEmail / $adminPassword\n";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
