<?php
include "auth.php";
include "db.php";

$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Products</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div class="admin-container">
  <?php include "includes/sidebar.php"; ?>

  <main class="main">
    <?php include "includes/header.php"; ?>

    <div class="page-header">
      <h2>Products</h2>
      <a href="product-add.php" class="btn">+ Add Product</a>
    </div>

    <div class="table-wrapper">
      <table class="products-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Image</th>
            <th>Name</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>

        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td>
              <?php if ($row['image']): ?>
                <img src="uploads/<?= $row['image'] ?>" class="product-img">
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= $row['price'] ?> DA</td>
            <td>
              <span class="status <?= $row['status'] ?>">
                <?= ucfirst($row['status']) ?>
              </span>
            </td>
            <td>
              <a href="product-edit.php?id=<?= $row['id'] ?>" class="action edit">Edit</a>
              <a href="product-delete.php?id=<?= $row['id'] ?>"
                 class="action delete"
                 onclick="return confirm('Delete this product?')">
                 Delete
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
