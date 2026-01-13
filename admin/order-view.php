<?php
include "auth.php";
include "db.php";

$id = (int)$_GET['id'];

// الطلب
$order = $conn->query("SELECT * FROM orders WHERE id=$id")->fetch_assoc();
if (!$order) die("Order not found");

// عناصر الطلب
$items = $conn->query("
  SELECT * FROM order_items WHERE order_id=$id
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Order #<?= $id ?></title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body>

<div class="admin-container">
<?php include "includes/sidebar.php"; ?>

<main class="main">
<?php include "includes/header.php"; ?>

<div class="page-header">
  <h2>Order #<?= $id ?></h2>
  <span class="status <?= $order['status'] ?>"><?= ucfirst($order['status']) ?></span>
</div>

<div class="order-details-wrapper">
  
  <!-- Customer Info -->
  <div class="info-box">
    <h3>Customer Information</h3>
    <div class="info-row">
      <span class="label">Name:</span>
      <span class="value"><?= htmlspecialchars($order['customer_name']) ?></span>
    </div>
    <div class="info-row">
      <span class="label">Email:</span>
      <span class="value"><?= htmlspecialchars($order['email']) ?></span>
    </div>
    <div class="info-row">
      <span class="label">Phone:</span>
      <span class="value"><?= htmlspecialchars($order['phone']) ?></span>
    </div>
    <div class="info-row">
      <span class="label">Address:</span>
      <span class="value"><?= htmlspecialchars($order['address']) ?></span>
    </div>
    <div class="info-row">
      <span class="label">Date:</span>
      <span class="value"><?= date('Y-m-d H:i', strtotime($order['created_at'])) ?></span>
    </div>
  </div>

  <!-- Order Items -->
  <div class="info-box">
    <h3>Order Items</h3>
    <div class="table-wrapper">
      <table class="products-table">
        <thead>
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $totalAmount = 0;
          while($item = $items->fetch_assoc()): 
            $itemTotal = $item['price'] * $item['quantity'];
            $totalAmount += $itemTotal;
          ?>
          <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= number_format($item['price'], 2) ?> DA</td>
            <td><?= $item['quantity'] ?></td>
            <td><?= number_format($itemTotal, 2) ?> DA</td>
          </tr>
          <?php endwhile; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3" style="text-align:right; font-weight:600;">Total:</td>
            <td style="font-weight:700; color:#f9b000;"><?= number_format($order['total'], 2) ?> DA</td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>

  <!-- Update Status -->
  <div class="info-box">
    <h3>Update Order Status</h3>
    <form method="post" action="order-status.php" class="status-form">
      <input type="hidden" name="id" value="<?= $id ?>">
      <div class="form-group">
        <select name="status" class="status-select">
          <option value="pending" <?= $order['status']=='pending'?'selected':'' ?>>Pending</option>
          <option value="processing" <?= $order['status']=='processing'?'selected':'' ?>>Processing</option>
          <option value="completed" <?= $order['status']=='completed'?'selected':'' ?>>Completed</option>
          <option value="cancelled" <?= $order['status']=='cancelled'?'selected':'' ?>>Cancelled</option>
        </select>
        <button type="submit" class="btn">Update Status</button>
      </div>
    </form>
  </div>

</div>

</main>
</div>

</body>
</html>