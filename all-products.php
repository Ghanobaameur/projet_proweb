<?php
require 'db.php';
require 'includes/header.php';

// جلب جميع المنتجات النشطة
$stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE status='active' ORDER BY created_at DESC");
$stmt->execute();
$products = $stmt->fetchAll();
?>

<section class="products">
  <div class="container">
    <h2>All Products</h2>
    <div class="products_grid">

      <?php if ($products): ?>
        <?php foreach ($products as $product): ?>
          <div class="product-card">
            <a href="product.php?id=<?= $product['id'] ?>" class="product-img">
              <img src="admin/uploads/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            </a>
            <div class="product-info">
              <h4><?= htmlspecialchars($product['name']) ?></h4>
              <p class="price"><?= number_format($product['price'], 2) ?> DA</p>
              <a href="product.php?id=<?= $product['id'] ?>" class="btn">View Product</a>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No products available</p>
      <?php endif; ?>

    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
