<?php
require 'db.php';             // تعريف $pdo من PDO
require 'includes/header.php';
?>

<!-- PRODUCTS SECTION -->
<section class="products">
  <div class="container">
    <h2>Our Products</h2>
    <div class="products_grid">

      <?php
      // جلب المنتجات النشطة من قاعدة البيانات باستخدام PDO
      $stmt = $pdo->prepare("
          SELECT id, name, price, image 
          FROM products 
          WHERE status = 'active'
          ORDER BY created_at DESC
      ");
      $stmt->execute();
      $products = $stmt->fetchAll();

      if ($products):
        foreach ($products as $product):
      ?>

          <div class="product-card">
            <a href="product.php?id=<?= $product['id'] ?>" class="product-img">
              <?php if ($product['image'] && file_exists("admin/uploads/".$product['image'])): ?>
                <img src="admin/uploads/<?= htmlspecialchars($product['image']) ?>"
                     alt="<?= htmlspecialchars($product['name']) ?>">
              <?php else: ?>
                <img src="assets/img/no-image.png" alt="No Image">
              <?php endif; ?>
            </a>

            <div class="product-info">
              <h4><?= htmlspecialchars($product['name']) ?></h4>
              <p class="price"><?= number_format($product['price'], 2) ?> DA</p>
              <a href="product.php?id=<?= $product['id'] ?>" class="btn">
                View Product
              </a>
            </div>
          </div>

      <?php
        endforeach;
      else:
      ?>
        <p>No products available</p>
      <?php endif; ?>

    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
