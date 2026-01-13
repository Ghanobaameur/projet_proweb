<?php
include "auth.php";
include "db.php";

$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Orders</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div class="admin-container">
<?php include "includes/sidebar.php"; ?>

<main class="main">
<?php include "includes/header.php"; ?>

<div class="page-header">
  <h2>Orders</h2>
</div>

<div class="table-wrapper">
<table class="products-table">
  <thead>
    <tr>
      <th>#</th>
      <th>Customer</th>
      <th>Email</th>
      <th>Total</th>
      <th>Status</th>
      <th>Date</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>

  <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['customer_name']) ?></td>
      <td><?= htmlspecialchars($row['email']) ?></td>
      <td><?= $row['total'] ?> DA</td>
      <td>
        <span class="status <?= $row['status'] ?>">
          <?= ucfirst($row['status']) ?>
        </span>
      </td>
      <td><?= $row['created_at'] ?></td>
      <td>
        <a href="order-view.php?id=<?= $row['id'] ?>" class="action edit">
          View
        </a>
      </td>
        </tr>
  <?php endwhile; ?>

  </tbody>
</table>
</div>

</main>
</div>

</body>
</html>

