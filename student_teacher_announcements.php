<?php
session_start();
include("db.php");

// agar student login nahi hai to redirect
if (!isset($_SESSION['student_username'])) {
    header("Location: student_login.php");
    exit();
}

$student_username = $_SESSION['student_username'];

// Announcement fetch only for students (student + all)
$sql = "SELECT * FROM announcements 
        WHERE audience='student' OR audience='all' 
        ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Announcements | Student Panel</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg, #000000, #003333, #000000);
      font-family: 'Poppins', sans-serif;
      color: white;
      padding: 30px;
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #FFD700;
    }
    .card {
      background: rgba(255, 255, 255, 0.08);
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 20px;
      box-shadow: 0 0 10px rgba(0,255,200,0.3);
      transition: 0.3s ease;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 20px rgba(0,255,200,0.4);
    }
    .card h3 {
      margin: 0 0 10px;
      color: yellow;
    }
    .card p {
      margin: 0;
    }
    .card .date {
      margin-top: 10px;
      color: #ccc;
      font-size: 13px;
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
  <h1>📢 Teacher Announcements</h1>

  <?php if (mysqli_num_rows($result) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
      <div class="card">
        <h3><i class="fas fa-bell"></i> <?= htmlspecialchars($row['title']) ?></h3>
        <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
        <div class="date">
          <i class="fas fa-calendar-alt"></i>
          <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="text-align:center;">No announcements available for students.</p>
  <?php endif; ?>

  <a href="student_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</body>
</html>
