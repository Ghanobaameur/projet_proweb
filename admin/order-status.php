<?php
include "auth.php";
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $status = $_POST['status'];
    
    // التحقق من الحالة المدخلة
    $allowed_statuses = ['pending', 'processing', 'completed', 'cancelled'];
    
    if (in_array($status, $allowed_statuses)) {
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        
        if ($stmt->execute()) {
            header("Location: order-view.php?id=$id&success=1");
        } else {
            header("Location: order-view.php?id=$id&error=1");
        }
    } else {
        header("Location: order-view.php?id=$id&error=invalid");
    }
} else {
    header("Location: orders.php");
}
exit;
?>