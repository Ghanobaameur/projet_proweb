<?php
include "auth.php";
include "db.php";

// إحصائيات Dashboard
$products_count = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
$orders_count   = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
$users_count    = $conn->query("SELECT COUNT(DISTINCT email) as total FROM orders")->fetch_assoc()['total'];

// تضمين head
include "includes/head.php";
?>

<div class="admin-container">
  <?php include "includes/sidebar.php"; ?>

  <main class="main">
    <?php include "includes/header.php"; ?>

    <div class="cards">
      <a href="products.php" class="card card-link">
        <span class="card-title">Products</span>
        <span class="card-number"><?= $products_count ?></span>
      </a>

      <a href="orders.php" class="card card-link">
        <span class="card-title">Orders</span>
        <span class="card-number"><?= $orders_count ?></span>
      </a>

      <a href="users.php" class="card card-link">
        <span class="card-title">Users</span>
        <span class="card-number"><?= $users_count ?></span>
      </a>
    </div>

  </main>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>