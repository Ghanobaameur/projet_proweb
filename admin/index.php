<?php
session_start();
if (isset($_SESSION['admin'])) {
  header("Location: dashboard.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Login | TOPICO</title>
  <link rel="stylesheet" href="assets/css/admin.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body class="login-page">

<form class="login-box" method="POST" action="login.php">
  <h2>TOPICO Admin</h2>

  <input type="text" name="username" placeholder="Username" required>
  <input type="password" name="password" placeholder="Password" required>

  <button type="submit">Login</button>

  <?php if (isset($_GET['error'])): ?>
    <p class="error">Invalid login</p>
  <?php endif; ?>
</form>

</body>
</html>
