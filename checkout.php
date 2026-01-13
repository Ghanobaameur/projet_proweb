<?php
require 'cart-functions.php';
require 'includes/header.php';

$items = getCartItems();
$total = getCartTotal();

if (!$items) {
    header("Location: cart.php");
    exit;
}
?>

<section class="checkout-page">
  <div class="container">
    
    <div class="checkout-header">
      <h2>
        <i class="fa-solid fa-clipboard-check"></i>
        إتمام الطلب
      </h2>
      <div class="checkout-steps">
        <div class="step active">
          <span class="step-number">1</span>
          <span class="step-text">معلومات التوصيل</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
          <span class="step-number">2</span>
          <span class="step-text">تأكيد الطلب</span>
        </div>
      </div>
    </div>

    <div class="checkout-wrapper">
      
      <div class="checkout-form">
        <div class="form-header">
          <i class="fa-solid fa-user"></i>
          <h3>معلومات التوصيل</h3>
        </div>
        
        <form method="post" action="place-order.php" id="checkout-form">
          
          <div class="form-group">
            <label for="name">
              <i class="fa-solid fa-user"></i>
              الاسم الكامل *
            </label>
            <input type="text" name="name" id="name" required placeholder="أدخل اسمك الكامل">
          </div>

          <div class="form-row">
            <div class="form-group">
              <label for="email">
                <i class="fa-solid fa-envelope"></i>
                البريد الإلكتروني *
              </label>
              <input type="email" name="email" id="email" required placeholder="example@email.com">
            </div>

            <div class="form-group">
              <label for="phone">
                <i class="fa-solid fa-phone"></i>
                رقم الهاتف *
              </label>
              <input type="tel" name="phone" id="phone" required placeholder="0555 123 456">
            </div>
          </div>

          <div class="form-group">
            <label for="address">
              <i class="fa-solid fa-location-dot"></i>
              العنوان الكامل *
            </label>
            <textarea name="address" id="address" rows="4" required placeholder="الولاية، المدينة، الشارع، رقم المنزل..."></textarea>
          </div>

          <button type="submit" class="btn-place-order">
            <i class="fa-solid fa-circle-check"></i>
            <span>تأكيد الطلب</span>
            <i class="fa-solid fa-arrow-left"></i>
          </button>
        </form>
      </div>

      <div class="order-summary">
        <div class="summary-header">
          <i class="fa-solid fa-receipt"></i>
          <h3>ملخص الطلب</h3>
        </div>
        
        <div class="summary-items">
          <?php foreach ($items as $item): ?>
            <div class="summary-item">
              <div class="item-details">
                <?php if ($item['image']): ?>
                  <img src="admin/uploads/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                <?php else: ?>
                  <img src="assets/img/no-image.png" alt="No Image">
                <?php endif; ?>
                <div>
                  <span class="item-name"><?= htmlspecialchars($item['name']) ?></span>
                  <span class="item-qty">الكمية: <?= $item['qty'] ?></span>
                </div>
              </div>
              <span class="item-price"><?= number_format($item['price'] * $item['qty'], 2) ?> DA</span>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="summary-breakdown">
          <div class="summary-row">
            <span>المجموع الفرعي:</span>
            <span><?= number_format($total, 2) ?> DA</span>
          </div>
          <div class="summary-row">
            <span>التوصيل:</span>
            <span class="free-shipping">مجاني</span>
          </div>
        </div>

        <div class="summary-total">
          <span>المجموع الكلي:</span>
          <span class="total-price">
            <i class="fa-solid fa-coins"></i>
            <?= number_format($total, 2) ?> DA
          </span>
        </div>

        <div class="secure-checkout">
          <i class="fa-solid fa-lock"></i>
          <span>عملية دفع آمنة ومشفرة</span>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>