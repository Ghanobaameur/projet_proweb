<?php
include "auth.php";
include "db.php";

$id = (int)$_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

if (!$product) {
  header("Location: products.php");
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name   = $_POST['name'];
  $price  = $_POST['price'];
  $status = $_POST['status'];

  if (!empty($_FILES['image']['name'])) {
    $imageName = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$imageName);

    $stmt = $conn->prepare(
      "UPDATE products SET name=?, price=?, status=?, image=? WHERE id=?"
    );
    $stmt->bind_param("sdssi", $name, $price, $status, $imageName, $id);
  } else {
    $stmt = $conn->prepare(
      "UPDATE products SET name=?, price=?, status=? WHERE id=?"
    );
    $stmt->bind_param("sdsi", $name, $price, $status, $id);
  }

  $stmt->execute();
  header("Location: products.php");
  exit;
}

include "includes/head.php";
?>

<div class="admin-container">
<?php include "includes/sidebar.php"; ?>

<main class="main">
<?php include "includes/header.php"; ?>

<div class="page-header">
  <h2><i class="fas fa-edit"></i> Edit Product</h2>
  <a href="products.php" class="btn-edit">
    <i class="fas fa-arrow-left"></i>
    Back to Products
  </a>
</div>

<form method="POST" enctype="multipart/form-data" class="form-box">
  <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" placeholder="Product name" required>
  
  <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" placeholder="Price" required>

  <select name="status">
    <option value="active" <?= $product['status']=='active'?'selected':'' ?>>Active</option>
    <option value="inactive" <?= $product['status']=='inactive'?'selected':'' ?>>Inactive</option>
  </select>

  <?php if ($product['image']): ?>
  <div style="margin-bottom: 15px;">
    <img src="uploads/<?= $product['image'] ?>" style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
    <p style="font-size: 12px; color: #6b7280; margin-top: 5px;">Current Image</p>
  </div>
  <?php endif; ?>

  <input type="file" name="image" accept="image/*">
  <small style="color: #6b7280; display: block; margin-top: -10px; margin-bottom: 15px;">Leave empty to keep current image</small>

  <button class="btn-primary" type="submit">
    <i class="fas fa-save"></i>
    Update Product
  </button>
</form>

</main>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>