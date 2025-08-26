<?php
session_start();
include 'db.php';

// Check login
if (!isset($_SESSION['student_username'])) {
    header("Location: student_login.php");
    exit();
}

$username = $_SESSION['student_username'];
$query = "SELECT * FROM students WHERE username='$username'";
$result = mysqli_query($conn, $query);
$student = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Profile</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg, #000000, #003333, #000000);
      font-family: 'Poppins', sans-serif;
      color: white;
      padding: 30px;
    }
    .profile-card {
      background: rgba(255, 255, 255, 0.08);
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,255,200,0.3);
      max-width: 600px;
      margin: auto;
      transition: 0.3s ease;
    }
    .profile-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 25px rgba(0,255,200,0.4);
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #FFD700;
    }
    .profile-item {
      margin: 12px 0;
      font-size: 16px;
    }
    .profile-item i {
      color: #00ffc3;
      margin-right: 10px;
    }
    a.back-link {
      display: block;
      text-align: center;
      margin-top: 30px;
      color: #FFD700;
      text-decoration: none;
      font-size: 14px;
    }
    a.back-link:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

  <h1>🎓 Student Profile</h1>
  <div class="profile-card">
    <div class="profile-item"><i class="fas fa-user"></i><b>Name:</b> <?= htmlspecialchars($student['name']) ?></div>
    <div class="profile-item"><i class="fas fa-id-badge"></i><b>Username:</b> <?= htmlspecialchars($student['username']) ?></div>
    <div class="profile-item"><i class="fas fa-lock"></i><b>Password:</b> <?= htmlspecialchars($student['password']) ?></div>
    <!-- Agar DB me aur fields ho (email, phone, rollno) to yaha add kar sakte ho -->
  </div>

  <a href="student_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

</body>
</html>
