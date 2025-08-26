<?php
include("db.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // Check new password match
    if ($new_pass !== $confirm_pass) {
        $_SESSION['error'] = "New password and confirm password do not match!";
        header("Location: teacher_reset_password.php");
        exit();
    }

    // Update new password
    $update_sql = "UPDATE teachers SET password=? WHERE username=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ss", $new_pass, $username);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Password updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating password!";
    }
    $stmt->close();

    header("Location: teacher_reset_password.php");
    exit();
}
?>
