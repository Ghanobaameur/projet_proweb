<?php
include "auth.php";
include "db.php"; // إضافة هذا السطر لتعريف $conn
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="admin-container">
  <?php include "includes/sidebar.php"; ?>

  <main class="main">
    <?php include "includes/header.php"; ?>

    <?php
    $products_count = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];
    $orders_count   = $conn->query("SELECT COUNT(*) as total FROM orders")->fetch_assoc()['total'];
    $users_count    = $conn->query("SELECT COUNT(DISTINCT email) as total FROM orders")->fetch_assoc()['total'];
    ?>
    <div class="cards">
      <div class="card">Products: <?= $products_count ?></div>
      <div class="card">Orders: <?= $orders_count ?></div>
      <div class="card">Users: <?= $users_count ?></div>
    </div>

  </main>
</div>

</body>
</html>
