<?php require_once 'cart-functions.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Chouaib Eco</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css">
</head>
<body>

<header>
  <div class="container top-nav">
    <!-- LOGO -->
    <a href="index.php" class="logo">
      <img src="assets/img/logo-black.png" alt="Chouaib Eco Logo">
    </a>

    <!-- SEARCH FORM -->
    <form class="search" action="all-products.php" method="get">
      <input type="search" name="q" placeholder="Search for products...">
      <button type="submit">Search</button>
    </form>

    <!-- CART -->
    <div class="cart_header">
      <div onclick="open_Cart()" class="icon_cart">
        <i class="fa-solid fa-bag-shopping"></i>
        <span class="count_items"><?= getCartCount() ?></span>
      </div>
      <div class="total_price">
        <p>My Cart:</p>
        <p class="price_cart_head"><?= number_format(getCartTotal(),2) ?> DA</p>
      </div>
    </div>
  </div>

  <!-- NAVIGATION -->
  <nav>
    <div class="container">
      <ul>
        <li class="active"><a href="index.php">Home</a></li>
        <li><a href="all-products.php">All Products</a></li>
        <li><a href="about-us.php">About Us</a></li>
        <li><a href="contact.php">Contact</a></li>
      </ul>
    </div>
  </nav>
</header>

<!-- CART SIDEBAR -->
<div class="Cart">
  <div class="top_Cart">
    <h3>My Cart <span>(<?= getCartCount() ?> items)</span></h3>
    <span class="close_Cart" onclick="close_Cart()">&times;</span>
  </div>
  <div class="items_in_Cart">
    <p>Your cart is empty</p>
  </div>
  <div class="button_Cart">
    <div class="total">
      <span>Total:</span>
      <span class="price_Cart_total">0 DA</span>
    </div>
    <a href="cart.php">View Cart</a>
    <a href="checkout.php" class="btp_Cart">Checkout</a>
  </div>
</div>
