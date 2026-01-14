<?php
require 'db.php';
require 'cart-functions.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Invalid product']);
    exit;
}

// جلب المنتج من قاعدة البيانات
$stmt = $pdo->prepare("
    SELECT id, name, price, image 
    FROM products 
    WHERE id = ? AND status = 'active'
");
$stmt->execute([$id]);
$product = $stmt->fetch();

if ($product) {
    addToCart($product);
    
    $totalItems = getCartCount();
    $totalPrice = number_format(getCartTotal(), 2) . " DA";
    $items = getCartItems();

    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'totalItems' => $totalItems,
        'totalPrice' => $totalPrice,
        'items' => array_values($items)
    ]);
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Product not found']);
}

exit;
?>