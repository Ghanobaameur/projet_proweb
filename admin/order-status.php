<?php
include "auth.php";
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id'];
    $status = trim($_POST['status']);
    
    // التحقق من الحالة المدخلة
    $allowed_statuses = ['pending', 'processing', 'completed', 'cancelled'];
    
    if (!in_array($status, $allowed_statuses)) {
        header("Location: order-view.php?id=$id&error=invalid");
        exit;
    }
    
    // استخدام prepared statement للأمان
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id);
    
    if ($stmt->execute()) {
        // التحقق من أن التحديث تم بنجاح
        if ($stmt->affected_rows > 0) {
            $stmt->close();
            header("Location: order-view.php?id=$id&success=1");
            exit;
        } else {
            // لم يتم تغيير أي شيء (ربما نفس الحالة)
            $stmt->close();
            header("Location: order-view.php?id=$id&success=1");
            exit;
        }
    } else {
        $stmt->close();
        header("Location: order-view.php?id=$id&error=1");
        exit;
    }
} else {
    header("Location: orders.php");
    exit;
}
?>