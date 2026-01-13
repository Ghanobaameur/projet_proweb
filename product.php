<?php
require 'db.php';
require 'includes/header.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    echo "<p class='container'>Invalid product</p>";
    require 'includes/footer.php';
    exit;
}

$stmt = $pdo->prepare("
    SELECT id, name, price, image 
    FROM products 
    WHERE id = ? AND status = 'active'
");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<p class='container'>Product not found</p>";
    require 'includes/footer.php';
    exit;
}

$image = $product['image'] 
    ? "admin/uploads/" . htmlspecialchars($product['image']) 
    : "assets/img/no-image.png";
?>

<section class="product-single">
  <div class="container product-wrapper">

    <div class="product-image">
      <img src="<?= $image ?>" alt="<?= htmlspecialchars($product['name']) ?>">
    </div>

    <div class="product-details">
      <h2><?= htmlspecialchars($product['name']) ?></h2>
      <p class="price"><?= number_format($product['price'], 2) ?> DA</p>

      <p class="description">
        This product is available now with high quality and best price.
      </p>

      <form method="post" action="add-to-cart.php">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
        <button class="btn add-cart">Add to Cart</button>
      </form>

    </div>

  </div>
</section>

<?php require 'includes/footer.php'; ?>
