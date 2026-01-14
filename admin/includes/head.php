<?php
$current_page = basename($_SERVER['PHP_SELF'], '.php');

$page_titles = [
    'dashboard' => 'Dashboard',
    'orders' => 'Orders',
    'order-view' => 'Order Details',
    'products' => 'Products',
    'product-add' => 'Add Product',
    'product-edit' => 'Edit Product',
    'users' => 'Users',
];

$page_title = $page_titles[$current_page] ?? 'Admin Panel';
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?> | TOPICO Admin</title>
  
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <link rel="stylesheet" href="assets/css/admin.css">
  <link rel="stylesheet" href="assets/css/components.css">
  
  <?php
  $page_css = [
      'orders' => 'orders.css',
      'order-view' => 'order-view.css',
      'products' => 'products.css',
      'users' => 'users.css'
  ];
  
  if (isset($page_css[$current_page])):
  ?>
  <link rel="stylesheet" href="assets/css/<?= $page_css[$current_page] ?>">
  <?php endif; ?>
</head>
<body>