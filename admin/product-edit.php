<?php
include "auth.php";
include "db.php";

$id = (int)$_GET['id'];
$product = $conn->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();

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
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Product</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div class="admin-container">
<?php include "includes/sidebar.php"; ?>

<main class="main">
<?php include "includes/header.php"; ?>

<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data" class="form-box">
  <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" required>
  <input type="number" step="0.01" name="price" value="<?= $product['price'] ?>" required>

  <select name="status">
    <option value="active" <?= $product['status']=='active'?'selected':'' ?>>Active</option>
    <option value="inactive" <?= $product['status']=='inactive'?'selected':'' ?>>Inactive</option>
  </select>

  <input type="file" name="image">

  <button class="btn">Update</button>
</form>

</main>
</div>

</body>
</html>
