<?php
require 'cart-functions.php';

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
?>