<?php
session_start();
include 'db.php';

// Agar student login nahi hua ho to redirect
if (!isset($_SESSION['student_username'])) {
    header("Location: student_login.php");
    exit();
}

$username = $_SESSION['student_username'];

// Student ka record fetch
$query_student = "SELECT * FROM students WHERE username='$username'";
$result_student = mysqli_query($conn, $query_student);
$student = mysqli_fetch_assoc($result_student);

// Attendance fetch
$query_attendance = "SELECT * FROM attendance WHERE roll_no='" . $student['roll_no'] . "' ORDER BY date DESC";
$result_attendance = mysqli_query($conn, $query_attendance);

// Attendance summary counts
$query_summary = "SELECT 
    SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) AS present_count,
    SUM(CASE WHEN status='Absent' THEN 1 ELSE 0 END) AS absent_count,
    COUNT(*) AS total_classes
    FROM attendance WHERE roll_no='" . $student['roll_no'] . "'";

$summary_result = mysqli_query($conn, $query_summary);
$summary = mysqli_fetch_assoc($summary_result);


$present_count = $summary['present_count'];
$absent_count = $summary['absent_count'];
$total_classes = $summary['total_classes'];

$percentage = $total_classes > 0 ? round(($present_count / $total_classes) * 100, 2) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Attendance</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg, #000000, #003333, #000000);
      font-family: 'Poppins', sans-serif;
      color: white;
      padding: 30px;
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
    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #FFD700;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      padding: 12px;
      border-bottom: 1px solid rgba(255,255,255,0.2);
      text-align: center;
    }
    th {
      color: yellow;
    }
    td.present {
      color: #00ff99;
      font-weight: bold;
    }
    td.absent {
      color: crimson;
      font-weight: bold;
    }
    .summary {
      margin-top: 20px;
      text-align: center;
      font-size: 18px;
    }
    .summary span {
      margin: 0 15px;
    }
    .percentage {
      color: #FFD700;
      font-size: 20px;
      font-weight: bold;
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

  <h1>📊 Student Attendance</h1>

  <div class="card">
    <p><i class="fas fa-user"></i> <b>Name:</b> <?= htmlspecialchars($student['name']) ?></p>
    <p><i class="fas fa-id-badge"></i> <b>Username:</b> <?= htmlspecialchars($student['username']) ?></p>
  </div>

  <div class="card">
    <h3>📅 Attendance Records</h3>
    <table>
      <tr>
        <th>Date</th>
        <th>Status</th>
        <th>Marked By</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($result_attendance)): ?>
        <tr>
          <td><?= date("d M Y", strtotime($row['date'])) ?></td>
          <td class="<?= strtolower($row['status']) ?>">
            <?= htmlspecialchars($row['status']) ?>
          </td>
          <td><?= htmlspecialchars($row['teacher_username']) ?></td>
        </tr>
      <?php endwhile; ?>
    </table>

    <!-- Attendance Summary -->
    <div class="summary">
      <span>✅ Present: <?= $present_count ?></span>
      <span>❌ Absent: <?= $absent_count ?></span>
      <span>📚 Total: <?= $total_classes ?></span>
      <div class="percentage">📈 Attendance: <?= $percentage ?>%</div>
    </div>
  </div>

  <a href="student_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

</body>
</html>
