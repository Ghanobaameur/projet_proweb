<?php
include "auth.php";
include "db.php";

$statusFilter = isset($_GET['status']) ? $_GET['status'] : 'all';

if ($statusFilter == 'all') {
  $result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
} else {
  $stmt = $conn->prepare("SELECT * FROM orders WHERE status = ? ORDER BY id DESC");
  $stmt->bind_param("s", $statusFilter);
  $stmt->execute();
  $result = $stmt->get_result();
}

$stats = [
  'all' => $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'],
  'pending' => $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='pending'")->fetch_assoc()['count'],
  'processing' => $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='processing'")->fetch_assoc()['count'],
  'completed' => $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='completed'")->fetch_assoc()['count'],
  'cancelled' => $conn->query("SELECT COUNT(*) as count FROM orders WHERE status='cancelled'")->fetch_assoc()['count']
];

include "includes/head.php";
?>

<div class="admin-container">
<?php include "includes/sidebar.php"; ?>

<main class="main">
<?php include "includes/header.php"; ?>

<div class="page-header">
  <h2><i class="fas fa-shopping-cart"></i> Orders Management</h2>
</div>

<div class="stats-grid">
  <a href="orders.php?status=all" class="stat-card all <?= $statusFilter=='all'?'active':'' ?>">
    <div class="stat-header">
      <div class="stat-icon">
        <i class="fas fa-list"></i>
      </div>
      <span class="stat-label">All Orders</span>
    </div>
    <div class="stat-number"><?= $stats['all'] ?></div>
  </a>
  
  <a href="orders.php?status=pending" class="stat-card pending <?= $statusFilter=='pending'?'active':'' ?>">
    <div class="stat-header">
      <div class="stat-icon">
        <i class="fas fa-clock"></i>
      </div>
      <span class="stat-label">Pending</span>
    </div>
    <div class="stat-number"><?= $stats['pending'] ?></div>
  </a>
  
  <a href="orders.php?status=processing" class="stat-card processing <?= $statusFilter=='processing'?'active':'' ?>">
    <div class="stat-header">
      <div class="stat-icon">
        <i class="fas fa-spinner"></i>
      </div>
      <span class="stat-label">Processing</span>
    </div>
    <div class="stat-number"><?= $stats['processing'] ?></div>
  </a>
  
  <a href="orders.php?status=completed" class="stat-card completed <?= $statusFilter=='completed'?'active':'' ?>">
    <div class="stat-header">
      <div class="stat-icon">
        <i class="fas fa-check-circle"></i>
      </div>
      <span class="stat-label">Completed</span>
    </div>
    <div class="stat-number"><?= $stats['completed'] ?></div>
  </a>
  
  <a href="orders.php?status=cancelled" class="stat-card cancelled <?= $statusFilter=='cancelled'?'active':'' ?>">
    <div class="stat-header">
      <div class="stat-icon">
        <i class="fas fa-times-circle"></i>
      </div>
      <span class="stat-label">Cancelled</span>
    </div>
    <div class="stat-number"><?= $stats['cancelled'] ?></div>
  </a>
</div>

<div class="table-wrapper">
<?php if ($result->num_rows > 0): ?>
<table class="products-table">
  <thead>
    <tr>
      <th><i class="fas fa-hashtag"></i> ID</th>
      <th><i class="fas fa-user"></i> Customer</th>
      <th><i class="fas fa-phone"></i> Phone</th>
      <th><i class="fas fa-dollar-sign"></i> Total</th>
      <th><i class="fas fa-info-circle"></i> Status</th>
      <th><i class="fas fa-calendar"></i> Date</th>
      <th><i class="fas fa-cog"></i> Action</th>
    </tr>
  </thead>
  <tbody>

  <?php while($row = $result->fetch_assoc()): 
    $statusIcons = [
      'pending' => 'fa-clock',
      'processing' => 'fa-spinner',
      'completed' => 'fa-check-circle',
      'cancelled' => 'fa-times-circle'
    ];
    $statusIcon = $statusIcons[$row['status']] ?? 'fa-question-circle';
  ?>
    <tr>
      <td class="order-id">#<?= $row['id'] ?></td>
      <td>
        <div class="customer-info">
          <span class="customer-name"><?= htmlspecialchars($row['customer_name']) ?></span>
          <span class="customer-email"><?= htmlspecialchars($row['email']) ?></span>
        </div>
      </td>
      <td><?= htmlspecialchars($row['phone']) ?></td>
      <td class="order-total"><?= number_format($row['total'], 2) ?> DA</td>
      <td>
        <span class="status-badge <?= $row['status'] ?>">
          <i class="fas <?= $statusIcon ?>"></i>
          <?= ucfirst($row['status']) ?>
        </span>
      </td>
      <td class="order-date">
        <i class="far fa-calendar-alt"></i>
        <?= date('Y-m-d', strtotime($row['created_at'])) ?>
        <br>
        <small>
          <i class="far fa-clock"></i>
          <?= date('H:i', strtotime($row['created_at'])) ?>
        </small>
      </td>
      <td>
        <a href="order-view.php?id=<?= $row['id'] ?>" class="btn-view">
          <i class="fas fa-eye"></i>
          View Details
        </a>
      </td>
    </tr>
  <?php endwhile; ?>

  </tbody>
</table>
<?php else: ?>
  <div class="empty-state">
    <i class="fas fa-inbox"></i>
    <h3>No Orders Found</h3>
    <p>
      <?php if ($statusFilter != 'all'): ?>
        No orders with status "<?= ucfirst($statusFilter) ?>"
      <?php else: ?>
        No orders have been placed yet
      <?php endif; ?>
    </p>
  </div>
<?php endif; ?>
</div>

</main>
</div>

<script src="assets/js/main.js"></script>
<script>
document.querySelectorAll('.products-table tbody tr').forEach(row => {
  row.addEventListener('click', function(e) {
    if (e.target.closest('.btn-view')) return;
    const link = this.querySelector('.btn-view');
    if (link) window.location.href = link.href;
  });
});
</script>

</body>
</html>