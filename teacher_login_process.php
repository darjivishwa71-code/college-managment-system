<?php
session_start();
require 'db.php'; // DB connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // Teacher data fetch
    $sql = "SELECT * FROM teachers WHERE username='$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $teacher = mysqli_fetch_assoc($result);

        // Password check (Plain text, change to password_verify() if hashed)
        if ($password === $teacher['password']) {
            $_SESSION['teacher_logged_in'] = true;
            $_SESSION['teacher_id'] = $teacher['id']; // ID store
            $_SESSION['teacher_username'] = $teacher['username'];
            $_SESSION['teacher_name'] = $teacher['name'];

            header("Location: teacher_dashboard.php");
            exit();
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "Teacher not found.";
    }
}
?>
