<?php
require 'cart-functions.php';
require 'includes/header.php';

$items = getCartItems();
$total = getCartTotal();
?>

<section class="cart-page">
  <div class="container">
    <h2>سلة التسوق</h2>

    <?php if ($items): ?>
      <div class="cart-table-wrapper">
        <table class="cart-table">
          <thead>
            <tr>
              <th>المنتج</th>
              <th>السعر</th>
              <th>الكمية</th>
              <th>المجموع</th>
              <th>حذف</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($items as $item): ?>
              <tr data-product-id="<?= $item['id'] ?>">
                <td>
                  <div class="cart-product">
                    <?php if ($item['image']): ?>
                      <img src="admin/uploads/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    <?php else: ?>
                      <img src="assets/img/no-image.png" alt="No Image">
                    <?php endif; ?>
                    <span><?= htmlspecialchars($item['name']) ?></span>
                  </div>
                </td>
                <td class="item-price"><?= number_format($item['price'], 2) ?> DA</td>
                <td>
                  <div class="qty-control">
                    <button class="qty-btn qty-decrease" data-id="<?= $item['id'] ?>">
                      <i class="fa-solid fa-minus"></i>
                    </button>
                    <span class="qty-value"><?= $item['qty'] ?></span>
                    <button class="qty-btn qty-increase" data-id="<?= $item['id'] ?>">
                      <i class="fa-solid fa-plus"></i>
                    </button>
                  </div>
                </td>
                <td class="item-subtotal"><?= number_format($item['price'] * $item['qty'], 2) ?> DA</td>
                <td>
                  <button class="btn-remove-ajax" data-id="<?= $item['id'] ?>">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>

        <div class="cart-summary">
          <div class="summary-row">
            <span>المجموع الكلي:</span>
            <span class="total-amount" id="cart-total"><?= number_format($total, 2) ?> DA</span>
          </div>
          <div class="cart-actions-bottom">
            <a href="all-products.php" class="btn-continue">
              <i class="fa-solid fa-arrow-right"></i>
              متابعة التسوق
            </a>
            <a href="checkout.php" class="btn-checkout">
              <i class="fa-solid fa-credit-card"></i>
              إتمام الطلب
            </a>
          </div>
        </div>
      </div>

    <?php else: ?>
      <div class="empty-cart">
        <div class="empty-icon">
          <i class="fa-solid fa-cart-shopping"></i>
        </div>
        <h3>سلة التسوق فارغة</h3>
        <p>لم تقم بإضافة أي منتجات بعد</p>
        <a href="all-products.php" class="btn">
          <i class="fa-solid fa-shop"></i>
          تصفح المنتجات
        </a>
      </div>
    <?php endif; ?>

  </div>
</section>

<script>
// تحديث الكمية بشكل ديناميكي
document.querySelectorAll('.qty-increase, .qty-decrease').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const action = this.classList.contains('qty-increase') ? 'increase' : 'decrease';
        const row = this.closest('tr');
        const qtyValue = row.querySelector('.qty-value');
        const pricePerUnit = parseFloat(row.querySelector('.item-price').textContent.replace(/[^\d.]/g, ''));
        const subtotalElement = row.querySelector('.item-subtotal');
        
        // تعطيل الزر مؤقتاً
        this.disabled = true;
        
        fetch('update-cart.php', {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: `id=${id}&action=${action}`
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                // تحديث عدد العناصر في الهيدر
                const countItems = document.querySelector('.count_items');
                const priceCartHead = document.querySelector('.price_cart_head');
                if (countItems) countItems.textContent = data.totalItems;
                if (priceCartHead) priceCartHead.textContent = data.totalPrice;
                
                // البحث عن المنتج المحدّث
                const updatedItem = data.items.find(item => item.id == id);
                
                if (updatedItem) {
                    // تحديث الكمية
                    qtyValue.textContent = updatedItem.qty;
                    
                    // تحديث المجموع الفرعي
                    const newSubtotal = (pricePerUnit * updatedItem.qty).toFixed(2);
                    subtotalElement.textContent = newSubtotal + ' DA';
                } else {
                    // المنتج تم حذفه (الكمية وصلت لصفر)
                    row.remove();
                }
                
                // تحديث المجموع الكلي
                const cartTotal = document.getElementById('cart-total');
                if (cartTotal) cartTotal.textContent = data.totalPrice;
                
                // إعادة تفعيل الزر
                this.disabled = false;
                
                // إذا السلة فارغة، إعادة تحميل الصفحة
                if (data.totalItems === 0) {
                    location.reload();
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            this.disabled = false;
            alert('حدث خطأ، يرجى المحاولة مرة أخرى');
        });
    });
});

// حذف المنتج
document.querySelectorAll('.btn-remove-ajax').forEach(btn => {
    btn.addEventListener('click', function() {
        if (confirm('هل تريد حذف هذا المنتج من السلة؟')) {
            const id = this.dataset.id;
            const row = this.closest('tr');
            
            fetch('remove-from-cart.php', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `id=${id}`
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // حذف الصف مع تأثير
                    row.style.opacity = '0';
                    setTimeout(() => {
                        row.remove();
                        
                        // تحديث الواجهة
                        const countItems = document.querySelector('.count_items');
                        const priceCartHead = document.querySelector('.price_cart_head');
                        if (countItems) countItems.textContent = data.totalItems;
                        if (priceCartHead) priceCartHead.textContent = data.totalPrice;
                        
                        const cartTotal = document.getElementById('cart-total');
                        if (cartTotal) cartTotal.textContent = data.totalPrice;
                        
                        // إذا السلة فارغة، إعادة تحميل
                        if (data.totalItems === 0) {
                            location.reload();
                        }
                    }, 300);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('حدث خطأ، يرجى المحاولة مرة أخرى');
            });
        }
    });
});
</script>

<?php require 'includes/footer.php'; ?>