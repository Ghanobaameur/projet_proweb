<?php
session_start();
require "db.php";

$username = $_POST['username'];
$password = md5($_POST['password']);

$stmt = $conn->prepare(
  "SELECT id FROM admins WHERE username=? AND password=?"
);
$stmt->bind_param("ss", $username, $password);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 1) {
  $_SESSION['admin'] = $username;
  header("Location: dashboard.php");
} else {
  header("Location: index.php?error=1");
}
