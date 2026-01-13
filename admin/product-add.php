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
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Product</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div class="admin-container">
<?php include "includes/sidebar.php"; ?>

<main class="main">
<?php include "includes/header.php"; ?>

<h2>Add Product</h2>

<form method="POST" enctype="multipart/form-data" class="form-box">
  <input type="text" name="name" placeholder="Product name" required>
  <input type="number" step="0.01" name="price" placeholder="Price" required>

  <select name="status">
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
  </select>

  <input type="file" name="image">

  <button class="btn">Save</button>
</form>

</main>
</div>

</body>
</html>
