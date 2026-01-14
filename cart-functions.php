<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function addToCart($product) {
    $id = $product['id'];
    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = [
            'id' => $id,
            'name' => $product['name'],
            'price' => $product['price'],
            'qty' => 1,
            'image' => $product['image']
        ];
    } else {
        $_SESSION['cart'][$id]['qty']++;
    }
}

function getCartItems() {
    return $_SESSION['cart'] ?? [];
}

function getCartTotal() {
    $total = 0;
    foreach (getCartItems() as $item) {
        $total += $item['price'] * $item['qty'];
    }
    return $total;
}

function getCartCount() {
    $count = 0;
    foreach (getCartItems() as $item) {
        $count += $item['qty'];
    }
    return $count;
}

function removeFromCart($id) {
    unset($_SESSION['cart'][$id]);
}
?>
