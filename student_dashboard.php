<?php
session_start();
if(!isset($_SESSION['student_username'])){
    header("Location: student_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard | VAM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Font & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body {
      display: flex;
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      color: white;
      min-height: 100vh;
    }

    .sidebar {
      width: 250px;
      background: rgba(0, 0, 0, 0.9);
      padding-top: 30px;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      overflow-y: auto;
      box-shadow: 4px 0 10px rgba(0,0,0,0.5);
    }

    .sidebar h2 {
      text-align: center;
      color: #00ffc8;
      font-size: 22px;
      margin-bottom: 30px;
    }

    .sidebar a {
      display: block;
      padding: 15px 30px;
      color: white;
      text-decoration: none;
      font-size: 15px;
      transition: 0.3s;
    }

    .sidebar a:hover {
      background: #00ffc8;
      color: black;
    }

    .main-content {
      margin-left: 250px;
      width: calc(100% - 250px);
    }

    iframe {
      width: 100%;
      height: 100vh;
      border: none;
      background: #fff;
    }

    .logout {
      position: absolute;
      bottom: 20px;
      width: 100%;
      text-align: center;
    }

    .logout a {
      background: crimson;
      padding: 10px 20px;
      color: white;
      border-radius: 20px;
      text-decoration: none;
    }

    .logout a:hover {
      background: darkred;
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        position: relative;
        height: auto;
      }

      .main-content {
        margin-left: 0;
        width: 100%;
      }
    }
  </style>

</head>
<body>

<div class="sidebar">
  <h2>Student Panel</h2>

  <a href="student_home.php" target="mainFrame"><i class="fas fa-home"></i> Home</a>
  <a href="student_profile.php" target="mainFrame"><i class="fas fa-user"></i> Profile</a>
  <a href="student_attendance.php" target="mainFrame"><i class="fas fa-calendar-check"></i> Attendance</a>
  <a href="admin_announcements.php" target="mainFrame"><i class="fas fa-bullhorn"></i> Admin Announcements</a>
  <a href="student_teacher_announcements.php" target="mainFrame"><i class="fas fa-chalkboard-teacher"></i> Teacher Announcements</a>
  <a href="student_reset_password.php" target="mainFrame"><i class="fas fa-key"></i> Reset Password</a>

  <div class="logout">
    <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</div>

<div class="main-content">
  <iframe name="mainFrame" src="student_home.php"></iframe>
</div>

</body>
</html>
