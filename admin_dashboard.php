<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard | VAM</title>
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

    .sidebar a, .dropdown-btn {
      display: block;
      padding: 15px 30px;
      color: white;
      text-decoration: none;
      background: none;
      border: none;
      text-align: left;
      width: 100%;
      font-size: 15px;
      cursor: pointer;
      transition: 0.3s;
    }

    .sidebar a:hover, .dropdown-btn:hover {
      background: #00ffc8;
      color: black;
    }

    .dropdown-container {
      display: none;
      background: rgba(255,255,255,0.05);
    }

    .dropdown-container a {
      padding-left: 50px;
    }

    .main-content {
      margin-left: 250px;
      padding: 0;
      width: calc(100% - 250px);
    }

    iframe {
      width: 100%;
      height: 100vh;
      border: none;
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

  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const dropdowns = document.querySelectorAll(".dropdown-btn");
      dropdowns.forEach(btn => {
        btn.addEventListener("click", function () {
          this.classList.toggle("active");
          const container = this.nextElementSibling;
          container.style.display = (container.style.display === "block") ? "none" : "block";
        });
      });
    });
  </script>

</head>
<body>

<div class="sidebar">
  <h2>Admin Panel</h2>

  <a href="admin_home.php" target="mainFrame"><i class="fas fa-home"></i> Admin Home</a>

  <button class="dropdown-btn"><i class="fas fa-eye"></i> Check Options ▾</button>
  <div class="dropdown-container">
    <a href="checkoption_announcement.php" target="mainFrame">Announcement</a>
    <a href="checkoption_staff_report.php" target="mainFrame">Staff Report</a>
  </div>

  

  <button class="dropdown-btn"><i class="fas fa-user-graduate"></i> Student Manage ▾</button>
  <div class="dropdown-container">
    <a href="student_manage_insert.php" target="mainFrame">Insert</a>
    <a href="student_manage_details.php" target="mainFrame">Details</a>
  </div>

  <button class="dropdown-btn"><i class="fas fa-users"></i> Staff Manage ▾</button>
  <div class="dropdown-container">
    <a href="staff_manage_insert.php" target="mainFrame">Insert</a>
    <a href="staff_manage_details.php" target="mainFrame">Details</a>
  </div>

  <button class="dropdown-btn"><i class="fas fa-pen"></i> Mark Insert ▾</button>
  <div class="dropdown-container">
    <a href="mark_insert_insert.php" target="mainFrame">Insert</a>
    <a href="mark_insert_details.php" target="mainFrame">Details</a>
  </div>

  <a href="online_reg.php" target="mainFrame"><i class="fas fa-user-plus"></i> Online Reg</a>

  <div class="logout">
    <a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
  </div>
</div>

<div class="main-content">
  <iframe name="mainFrame" src="admin_home.php"></iframe>
</div>

</body>
</html>
