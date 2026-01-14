<?php
require 'cart-functions.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if ($id) {
    removeFromCart($id);
}

// إذا كان الطلب AJAX
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
    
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
    exit;
}

// إعادة توجيه عادية
header("Location: cart.php");
exit;
?>