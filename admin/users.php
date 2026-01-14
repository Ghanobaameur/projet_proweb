<?php
include "auth.php";
include "db.php";

$result = $conn->query("
  SELECT 
    customer_name,
    email,
    phone,
    COUNT(*) AS orders_count,
    SUM(total) AS total_spent,
    MAX(created_at) AS last_order_date
  FROM orders
  GROUP BY email
  ORDER BY total_spent DESC
");

// إحصائيات
$totalUsers = $result->num_rows;
$totalRevenue = $conn->query("SELECT SUM(total) as total FROM orders")->fetch_assoc()['total'] ?? 0;
$totalOrders = $conn->query("SELECT COUNT(*) as count FROM orders")->fetch_assoc()['count'];
$avgOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

include "includes/head.php";
?>

<div class="admin-container">
<?php include "includes/sidebar.php"; ?>

<main class="main">
<?php include "includes/header.php"; ?>

<div class="page-header">
  <h2><i class="fas fa-users"></i> Users Management</h2>
</div>

<!-- إحصائيات المستخدمين -->
<div class="users-stats">
  <div class="stat-box users">
    <div class="stat-icon-wrapper">
      <i class="fas fa-users"></i>
    </div>
    <div class="stat-content">
      <div class="stat-value"><?= $totalUsers ?></div>
      <div class="stat-title">Total Users</div>
    </div>
  </div>
  
  <div class="stat-box revenue">
    <div class="stat-icon-wrapper">
      <i class="fas fa-dollar-sign"></i>
    </div>
    <div class="stat-content">
      <div class="stat-value"><?= number_format($totalRevenue, 0) ?> DA</div>
      <div class="stat-title">Total Revenue</div>
    </div>
  </div>
  
  <div class="stat-box average">
    <div class="stat-icon-wrapper">
      <i class="fas fa-chart-line"></i>
    </div>
    <div class="stat-content">
      <div class="stat-value"><?= number_format($avgOrderValue, 0) ?> DA</div>
      <div class="stat-title">Avg Order Value</div>
    </div>
  </div>
</div>

<!-- جدول المستخدمين -->
<div class="table-wrapper">
<?php if ($result->num_rows > 0): ?>
<table class="products-table">
  <thead>
    <tr>
      <th><i class="fas fa-trophy"></i> Rank</th>
      <th><i class="fas fa-user"></i> Customer</th>
      <th><i class="fas fa-phone"></i> Phone</th>
      <th><i class="fas fa-shopping-bag"></i> Orders</th>
      <th><i class="fas fa-dollar-sign"></i> Total Spent</th>
      <th><i class="fas fa-clock"></i> Last Order</th>
    </tr>
  </thead>
  <tbody>

  <?php 
  $rank = 1;
  $result->data_seek(0);
  while($u = $result->fetch_assoc()): 
    $initial = strtoupper(substr($u['customer_name'], 0, 1));
    
    $rankClass = '';
    $rankIcon = '<i class="fas fa-hashtag"></i>';
    if ($rank == 1) {
      $rankClass = 'rank-1';
      $rankIcon = '<i class="fas fa-trophy rank-medal"></i>';
    } elseif ($rank == 2) {
      $rankClass = 'rank-2';
      $rankIcon = '<i class="fas fa-medal rank-medal"></i>';
    } elseif ($rank == 3) {
      $rankClass = 'rank-3';
      $rankIcon = '<i class="fas fa-award rank-medal"></i>';
    }
  ?>
  <tr>
    <td>
      <div class="user-rank <?= $rankClass ?>">
        <?= $rankIcon ?>
        <span><?= $rank ?></span>
      </div>
    </td>
    <td>
      <div class="user-details">
        <div class="user-avatar"><?= $initial ?></div>
        <div class="user-info">
          <span class="user-name"><?= htmlspecialchars($u['customer_name']) ?></span>
          <span class="user-email"><?= htmlspecialchars($u['email']) ?></span>
        </div>
      </div>
    </td>
    <td class="user-phone">
      <i class="fas fa-phone-alt"></i>
      <?= htmlspecialchars($u['phone']) ?>
    </td>
    <td>
      <span class="badge orders">
        <i class="fas fa-shopping-bag"></i>
        <?= $u['orders_count'] ?> Orders
      </span>
    </td>
    <td>
      <span class="badge spent">
        <?= number_format($u['total_spent'], 2) ?> DA
      </span>
    </td>
    <td class="last-order">
      <i class="far fa-calendar-alt"></i>
      <?= date('Y-m-d H:i', strtotime($u['last_order_date'])) ?>
    </td>
  </tr>
  <?php 
    $rank++;
  endwhile; 
  ?>

  </tbody>
</table>
<?php else: ?>
  <div class="empty-state">
    <i class="fas fa-users-slash"></i>
    <h3>No Users Found</h3>
    <p>No customers have placed orders yet</p>
  </div>
<?php endif; ?>
</div>

</main>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>