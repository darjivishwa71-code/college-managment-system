<?php
session_start();
include 'db.php'; // 🔄 Using your existing db.php

// Get data from form
$username = $_POST['username'];
$password = $_POST['password'];

// Escape inputs to prevent SQL injection
$username = mysqli_real_escape_string($conn, $username);
$password = mysqli_real_escape_string($conn, $password);

// Run query
$query = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
$result = mysqli_query($conn, $query);

// Check credentials
if (mysqli_num_rows($result) === 1) {
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;

    header("Location: admin_dashboard.php");
    exit();
} else {
    echo "<script>alert('❌ Invalid admin login!'); window.location.href='admin_login.php';</script>";
}
?>
