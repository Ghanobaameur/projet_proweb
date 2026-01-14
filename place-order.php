<?php
require 'db.php';
require 'cart-functions.php';

$items = getCartItems();
if (!$items) {
    header("Location: cart.php");
    exit;
}

$total = getCartTotal();

// التحقق من البيانات
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

if (empty($name) || empty($email) || empty($phone) || empty($address)) {
    header("Location: checkout.php?error=empty");
    exit;
}

try {
    // إضافة الطلب الرئيسي
    $stmt = $pdo->prepare("
        INSERT INTO orders (customer_name, email, phone, address, total)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$name, $email, $phone, $address, $total]);

    $orderId = $pdo->lastInsertId();

    // إضافة عناصر الطلب
    $stmtItem = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, name, price, quantity)
        VALUES (?, ?, ?, ?, ?)
    ");

    foreach ($items as $item) {
        $stmtItem->execute([
            $orderId,
            $item['id'],
            $item['name'],
            $item['price'],
            $item['qty']
        ]);
    }

    // تفريغ السلة
    unset($_SESSION['cart']);
    
    header("Location: thank-you.php?order=" . $orderId);
    exit;
    
} catch (PDOException $e) {
    header("Location: checkout.php?error=database");
    exit;
}
?>