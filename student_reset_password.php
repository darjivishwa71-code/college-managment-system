<?php
session_start();
include 'db.php';

// Student login check
if (!isset($_SESSION['student_username'])) {
    header("Location: student_login.php");
    exit();
}

$message = "";
$username = $_SESSION['student_username'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $old_password = mysqli_real_escape_string($conn, $_POST['old_password']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // Fetch old password from DB
    $query = "SELECT password FROM students WHERE username='$username'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    if ($row && $row['password'] === $old_password) {
        if ($new_password === $confirm_password) {
            $update = "UPDATE students SET password='$new_password' WHERE username='$username'";
            if (mysqli_query($conn, $update)) {
                $message = "<p style='color:lightgreen;'>✅ Password changed successfully!</p>";
            } else {
                $message = "<p style='color:red;'>❌ Error updating password!</p>";
            }
        } else {
            $message = "<p style='color:red;'>❌ New password & confirm password do not match!</p>";
        }
    } else {
        $message = "<p style='color:red;'>❌ Old password is incorrect!</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Reset Password</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg, #000000, #003333, #000000);
      font-family: 'Poppins', sans-serif;
      color: white;
      padding: 30px;
    }
    .form-container {
      background: rgba(255, 255, 255, 0.08);
      padding: 20px;
      border-radius: 15px;
      margin: auto;
      width: 400px;
      box-shadow: 0 0 10px rgba(0,255,200,0.3);
      transition: 0.3s ease;
    }
    .form-container:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 20px rgba(0,255,200,0.4);
    }
    input {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      border-radius: 10px;
      border: none;
      background: rgba(255,255,255,0.1);
      color: white;
    }
    button {
      background: #00ffc3;
      border: none;
      padding: 10px 25px;
      border-radius: 25px;
      color: black;
      cursor: pointer;
      margin-top: 10px;
      font-weight: bold;
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: yellow;
    }
    a.back-link {
      display: block;
      text-align: center;
      margin-top: 20px;
      color: #FFD700;
      text-decoration: none;
      font-size: 14px;
    }
    a.back-link:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="form-container">
    <h1><i class="fas fa-key"></i> Reset Password</h1>
    <?= $message ?>
    <form method="post">
      <input type="password" name="old_password" placeholder="Enter Old Password" required>
      <input type="password" name="new_password" placeholder="Enter New Password" required>
      <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
      <button type="submit">Change Password</button>
    </form>
  </div>
  <a href="student_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</body>
</html>
