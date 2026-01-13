<?php require 'includes/header.php'; ?>

<section class="contact-page">
  <div class="container">
    <h2>اتصل بنا</h2>

    <?php if (isset($_GET['success'])): ?>
      <div class="alert alert-success">
        تم إرسال رسالتك بنجاح! سنتواصل معك قريباً.
      </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
      <div class="alert alert-error">
        <?php
        if ($_GET['error'] === 'empty') {
            echo "جميع الحقول مطلوبة!";
        } elseif ($_GET['error'] === 'invalid_email') {
            echo "البريد الإلكتروني غير صحيح!";
        } else {
            echo "حدث خطأ، حاول مرة أخرى!";
        }
        ?>
      </div>
    <?php endif; ?>

    <form action="contact-submit.php" method="post" class="contact-form">
      <div class="form-group">
        <label for="name">الاسم *</label>
        <input type="text" name="name" id="name" required>
      </div>

      <div class="form-group">
        <label for="email">البريد الإلكتروني *</label>
        <input type="email" name="email" id="email" required>
      </div>

      <div class="form-group">
        <label for="message">الرسالة *</label>
        <textarea name="message" id="message" rows="5" required></textarea>
      </div>

      <button type="submit" class="btn">إرسال الرسالة</button>
    </form>

    <div class="contact-info">
      <h3>معلومات الاتصال</h3>
      <p><strong>البريد الإلكتروني:</strong> info@chouaibeco.com</p>
      <p><strong>الهاتف:</strong> +213 123 456 789</p>
      <p><strong>العنوان:</strong> الجزائر، سطيف</p>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>