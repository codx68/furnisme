<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'localhost';
$dbname = 'furnishme_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die("Database connection failed: " . htmlspecialchars($e->getMessage()));
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

function getCartItems(PDO $pdo): array {
    if (empty($_SESSION['cart'])) {
        return [];
    }
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();

    $items = [];
    foreach ($rows as $row) {
        $pid = (int)$row['id'];
        $qty = (int)($_SESSION['cart'][$pid] ?? 0);
        if ($qty > 0) {
            $row['quantity'] = $qty;
            $row['line_total'] = $qty * (float)$row['price'];
            $items[] = $row;
        }
    }
    return $items;
}

function getCartSubtotal(array $cartItems): float {
    $sum = 0.0;
    foreach ($cartItems as $item) {
        $sum += (float)$item['line_total'];
    }
    return $sum;
}