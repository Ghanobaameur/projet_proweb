<?php
include "auth.php";
include "db.php";

$result = $conn->query("
  SELECT 
    customer_name,
    email,
    phone,
    COUNT(*) AS orders_count,
    SUM(total) AS total_spent
  FROM orders
  GROUP BY email
  ORDER BY total_spent DESC
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Users</title>
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div class="admin-container">
<?php include "includes/sidebar.php"; ?>

<main class="main">
<?php include "includes/header.php"; ?>

<div class="page-header">
  <h2>Users</h2>
</div>

<div class="table-wrapper">
<table class="products-table">
<tr>
  <th>Name</th>
  <th>Email</th>
  <th>Phone</th>
  <th>Orders</th>
  <th>Total Spent</th>
</tr>

<?php while($u = $result->fetch_assoc()): ?>
<tr>
  <td><?= htmlspecialchars($u['customer_name']) ?></td>
  <td><?= htmlspecialchars($u['email']) ?></td>
  <td><?= htmlspecialchars($u['phone']) ?></td>
  <td><?= $u['orders_count'] ?></td>
  <td><?= $u['total_spent'] ?> DA</td>
</tr>
<?php endwhile; ?>
</table>
</div>

</main>
</div>

</body>
</html>
