<?php
include "auth.php";
include "db.php";

$id = (int)$_GET['id'];

// الطلب - استخدام prepared statement
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$order = $result->fetch_assoc();
$stmt->close();

if (!$order) {
    die("Order not found");
}

// عناصر الطلب
$stmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$items = $stmt->get_result();

include "includes/head.php";
?>

<div class="admin-container">
<?php include "includes/sidebar.php"; ?>

<main class="main">
<?php include "includes/header.php"; ?>

<!-- Alert Messages -->
<?php if (isset($_GET['success'])): ?>
<div class="alert alert-success">
  <i class="fas fa-check-circle"></i>
  <span>Order status updated successfully!</span>
</div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
<div class="alert alert-error">
  <i class="fas fa-exclamation-circle"></i>
  <span>Failed to update order status. Please try again.</span>
</div>
<?php endif; ?>

<!-- Order Header -->
<div class="order-header-box">
  <div class="order-title">
    <i class="fas fa-shopping-bag"></i>
    <h2>Order #<?= $id ?></h2>
  </div>
  <div class="order-status-badge status-<?= strtolower(trim($order['status'])) ?>">
    <?php
    $statusIcons = [
      'pending' => 'fa-clock',
      'processing' => 'fa-spinner',
      'completed' => 'fa-check-circle',
      'cancelled' => 'fa-times-circle'
    ];
    $currentStatus = strtolower(trim($order['status']));
    $icon = $statusIcons[$currentStatus] ?? 'fa-question-circle';
    ?>
    <i class="fas <?= $icon ?>"></i>
    <span><?= ucfirst($currentStatus) ?></span>
  </div>
</div>

<div class="order-details-wrapper">
  
  <!-- Customer Info -->
  <div class="info-box">
    <div class="box-header">
      <i class="fas fa-user"></i>
      <h3>Customer Information</h3>
    </div>
    <div class="info-content">
      <div class="info-row">
        <span class="label">
          <i class="fas fa-user-circle"></i>
          Name:
        </span>
        <span class="value"><?= htmlspecialchars($order['customer_name']) ?></span>
      </div>
      <div class="info-row">
        <span class="label">
          <i class="fas fa-envelope"></i>
          Email:
        </span>
        <span class="value"><?= htmlspecialchars($order['email']) ?></span>
      </div>
      <div class="info-row">
        <span class="label">
          <i class="fas fa-phone"></i>
          Phone:
        </span>
        <span class="value"><?= htmlspecialchars($order['phone']) ?></span>
      </div>
      <div class="info-row">
        <span class="label">
          <i class="fas fa-map-marker-alt"></i>
          Address:
        </span>
        <span class="value"><?= htmlspecialchars($order['address']) ?></span>
      </div>
      <div class="info-row">
        <span class="label">
          <i class="fas fa-calendar"></i>
          Date:
        </span>
        <span class="value"><?= date('Y-m-d H:i', strtotime($order['created_at'])) ?></span>
      </div>
    </div>
  </div>

  <!-- Order Items -->
  <div class="info-box">
    <div class="box-header">
      <i class="fas fa-box"></i>
      <h3>Order Items</h3>
    </div>
    <div class="info-content">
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
              <td><span class="qty-badge"><?= $item['quantity'] ?></span></td>
              <td class="item-total"><?= number_format($itemTotal, 2) ?> DA</td>
            </tr>
            <?php endwhile; ?>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="3" class="total-label">
                <i class="fas fa-receipt"></i>
                Total Amount:
              </td>
              <td class="total-amount"><?= number_format($order['total'], 2) ?> DA</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

  <!-- Update Status -->
  <div class="info-box status-update-box">
    <div class="box-header">
      <i class="fas fa-edit"></i>
      <h3>Update Order Status</h3>
    </div>
    <form method="post" action="order-status.php" class="status-form">
      <input type="hidden" name="id" value="<?= $id ?>">
      
      <div class="status-options">
        <?php 
        $currentStatus = strtolower(trim($order['status']));
        $statuses = [
          'pending' => ['icon' => 'fa-clock', 'label' => 'Pending'],
          'processing' => ['icon' => 'fa-spinner', 'label' => 'Processing'],
          'completed' => ['icon' => 'fa-check-circle', 'label' => 'Completed'],
          'cancelled' => ['icon' => 'fa-times-circle', 'label' => 'Cancelled']
        ];
        
        foreach ($statuses as $statusKey => $statusData):
          $isActive = ($currentStatus === $statusKey) ? 'active' : '';
          $isChecked = ($currentStatus === $statusKey) ? 'checked' : '';
        ?>
        <label class="status-option status-<?= $statusKey ?> <?= $isActive ?>">
          <input type="radio" name="status" value="<?= $statusKey ?>" <?= $isChecked ?> required>
          <div class="option-content">
            <i class="fas <?= $statusData['icon'] ?>"></i>
            <span><?= $statusData['label'] ?></span>
          </div>
        </label>
        <?php endforeach; ?>
      </div>

      <button type="submit" class="btn-update-status">
        <i class="fas fa-save"></i>
        Update Status
      </button>
    </form>
  </div>

</div>

</main>
</div>

<script src="assets/js/main.js"></script>
<script>
// تفعيل الحالة المحددة
document.querySelectorAll('.status-option input[type="radio"]').forEach(radio => {
  radio.addEventListener('change', function() {
    document.querySelectorAll('.status-option').forEach(option => {
      option.classList.remove('active');
    });
    
    if (this.checked) {
      this.closest('.status-option').classList.add('active');
    }
  });
});
</script>

</body>
</html>