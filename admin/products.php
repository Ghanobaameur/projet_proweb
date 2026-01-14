<?php
include "auth.php";
include "db.php";

// فلترة حسب الحالة
$statusFilter = isset($_GET['status']) ? $_GET['status'] : 'all';

if ($statusFilter == 'all') {
  $result = $conn->query("SELECT * FROM products ORDER BY id DESC");
} else {
  $stmt = $conn->prepare("SELECT * FROM products WHERE status = ? ORDER BY id DESC");
  $stmt->bind_param("s", $statusFilter);
  $stmt->execute();
  $result = $stmt->get_result();
}

// إحصائيات
$stats = [
  'all' => $conn->query("SELECT COUNT(*) as count FROM products")->fetch_assoc()['count'],
  'active' => $conn->query("SELECT COUNT(*) as count FROM products WHERE status='active'")->fetch_assoc()['count'],
  'inactive' => $conn->query("SELECT COUNT(*) as count FROM products WHERE status='inactive'")->fetch_assoc()['count']
];

include "includes/head.php";
?>

<div class="admin-container">
  <?php include "includes/sidebar.php"; ?>

  <main class="main">
    <?php include "includes/header.php"; ?>

    <div class="page-header">
      <h2><i class="fas fa-box"></i> Products Management</h2>
      <a href="product-add.php" class="btn-success">
        <i class="fas fa-plus-circle"></i>
        Add New Product
      </a>
    </div>

    <!-- إحصائيات المنتجات -->
    <div class="stats-grid">
      <a href="products.php?status=all" class="stat-card all <?= $statusFilter=='all'?'active':'' ?>">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-boxes"></i>
          </div>
          <span class="stat-label">All Products</span>
        </div>
        <div class="stat-number"><?= $stats['all'] ?></div>
      </a>
      
      <a href="products.php?status=active" class="stat-card active-filter <?= $statusFilter=='active'?'active':'' ?>">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-check-circle"></i>
          </div>
          <span class="stat-label">Active</span>
        </div>
        <div class="stat-number"><?= $stats['active'] ?></div>
      </a>
      
      <a href="products.php?status=inactive" class="stat-card inactive-filter <?= $statusFilter=='inactive'?'active':'' ?>">
        <div class="stat-header">
          <div class="stat-icon">
            <i class="fas fa-times-circle"></i>
          </div>
          <span class="stat-label">Inactive</span>
        </div>
        <div class="stat-number"><?= $stats['inactive'] ?></div>
      </a>
    </div>

    <!-- جدول المنتجات -->
    <div class="table-wrapper">
      <?php if ($result->num_rows > 0): ?>
      <table class="products-table">
        <thead>
          <tr>
            <th><i class="fas fa-hashtag"></i> ID</th>
            <th><i class="fas fa-image"></i> Image</th>
            <th><i class="fas fa-tag"></i> Name</th>
            <th><i class="fas fa-dollar-sign"></i> Price</th>
            <th><i class="fas fa-info-circle"></i> Status</th>
            <th><i class="fas fa-cog"></i> Actions</th>
          </tr>
        </thead>
        <tbody>

        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><strong>#<?= $row['id'] ?></strong></td>
            <td>
              <div class="product-img-wrapper">
                <?php if ($row['image']): ?>
                  <img src="uploads/<?= $row['image'] ?>" class="product-img" alt="<?= htmlspecialchars($row['name']) ?>">
                <?php else: ?>
                  <i class="fas fa-image product-img-placeholder"></i>
                <?php endif; ?>
              </div>
            </td>
            <td>
              <span class="product-name"><?= htmlspecialchars($row['name']) ?></span>
            </td>
            <td>
              <span class="product-price"><?= number_format($row['price'], 2) ?> DA</span>
            </td>
            <td>
              <span class="status-badge <?= $row['status'] ?>">
                <i class="fas fa-<?= $row['status']=='active'?'check':'times' ?>-circle"></i>
                <?= ucfirst($row['status']) ?>
              </span>
            </td>
            <td>
              <div class="action-buttons">
                <a href="product-edit.php?id=<?= $row['id'] ?>" class="btn-edit">
                  <i class="fas fa-edit"></i>
                  Edit
                </a>
                <a href="product-delete.php?id=<?= $row['id'] ?>"
                   class="btn-delete"
                   onclick="return confirmDelete('<?= htmlspecialchars($row['name']) ?>')">
                  <i class="fas fa-trash-alt"></i>
                  Delete
                </a>
              </div>
            </td>
          </tr>
        <?php endwhile; ?>

        </tbody>
      </table>
      <?php else: ?>
        <div class="empty-state">
          <i class="fas fa-box-open"></i>
          <h3>No Products Found</h3>
          <p>
            <?php if ($statusFilter != 'all'): ?>
              No products with status "<?= ucfirst($statusFilter) ?>"
            <?php else: ?>
              Start by adding your first product
            <?php endif; ?>
          </p>
        </div>
      <?php endif; ?>
    </div>

  </main>
</div>

<script src="assets/js/main.js"></script>
<script>
// تأكيد الحذف المحسّن
function confirmDelete(productName) {
  return confirm(`Are you sure you want to delete "${productName}"?\n\nThis action cannot be undone.`);
}
</script>

</body>
</html>