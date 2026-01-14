<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    // التحقق من البيانات
    if (empty($name) || empty($email) || empty($message)) {
        header("Location: contact.php?error=empty");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.php?error=invalid_email");
        exit;
    }

    // حفظ الرسالة في قاعدة البيانات
    try {
        $stmt = $pdo->prepare("
            INSERT INTO contact_messages (name, email, message) 
            VALUES (?, ?, ?)
        ");
        $stmt->execute([$name, $email, $message]);
        
        header("Location: contact.php?success=1");
        exit;
        
    } catch (PDOException $e) {
        header("Location: contact.php?error=db");
        exit;
    }

} else {
    header("Location: contact.php");
    exit;
}
?>