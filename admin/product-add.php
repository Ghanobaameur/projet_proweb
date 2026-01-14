<?php
include "auth.php";
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name   = $_POST['name'];
  $price  = $_POST['price'];
  $status = $_POST['status'];

  $imageName = null;
  if (!empty($_FILES['image']['name'])) {
    $imageName = time() . "_" . $_FILES['image']['name'];
    move_uploaded_file(
      $_FILES['image']['tmp_name'],
      "uploads/" . $imageName
    );
  }

  $stmt = $conn->prepare(
    "INSERT INTO products (name, price, status, image) VALUES (?,?,?,?)"
  );
  $stmt->bind_param("sdss", $name, $price, $status, $imageName);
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
  <h2><i class="fas fa-plus-circle"></i> Add New Product</h2>
  <a href="products.php" class="btn-edit">
    <i class="fas fa-arrow-left"></i>
    Back to Products
  </a>
</div>

<form method="POST" enctype="multipart/form-data" class="form-box">
  <input type="text" name="name" placeholder="Product name" required>
  <input type="number" step="0.01" name="price" placeholder="Price" required>

  <select name="status">
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
  </select>

  <input type="file" name="image" accept="image/*">

  <button class="btn-primary" type="submit">
    <i class="fas fa-save"></i>
    Save Product
  </button>
</form>

</main>
</div>

<script src="assets/js/main.js"></script>
</body>
</html>