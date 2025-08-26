<?php
session_start();
include "db.php"; // DB connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // DB check
    $sql = "SELECT * FROM students WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['student_logged_in'] = true;
        $_SESSION['student_username'] = $username;
        header("Location: student_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Invalid Username or Password'); window.location.href='student_login.php';</script>";
    }
}
?>
