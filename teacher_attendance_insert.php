<?php
include 'db.php';

// Attendance insert
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll_no = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $query = "INSERT INTO attendance (roll_no, student_name, date, status) 
              VALUES ('$roll_no', '$student_name', '$date', '$status')";
    mysqli_query($conn, $query);
}

// Fetch all attendance records
$result = mysqli_query($conn, "SELECT * FROM attendance ORDER BY date DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Attendance Insert</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg, #000000, #003333, #000000);     
      font-family: 'Poppins', sans-serif;
      color: white;
      padding: 30px;
    }
    .form-box, .card {
      background: rgba(255, 255, 255, 0.08);
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 30px;
      box-shadow: 0 0 10px rgba(0,255,200,0.3);
      transition: 0.3s ease;
    }
    .form-box:hover, .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 20px rgba(0,255,200,0.4);
    }
    input, select {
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
    }
    .card h3 {
      margin: 0 0 10px;
      color: yellow;
    }
    .card .date {
      color: #ccc;
      font-size: 13px;
    }
    .btn-edit, .btn-delete {
      display: inline-block;
      margin-top: 10px;
      margin-right: 10px;
      padding: 8px 16px;
      border-radius: 20px;
      text-decoration: none;
      font-weight: bold;
      font-size: 13px;
    }
    .btn-edit {
      background: #28a745;
      color: white;
    }
    .btn-delete {
      background: crimson;
      color: white;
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
    option {
    background-color: #222; /* dropdown option background */
    color: #00ffc3;         /* text color of options */
  }
  </style>
</head>
<body>

  <h1>📝 Add Attendance</h1>
  <form class="form-box" method="post">
    <input type="text" name="roll_no" placeholder="Roll No" required>
    <input type="text" name="student_name" placeholder="Student Name" required>
    <input type="date" name="date" required>
    <select name="status" required>
      <option value="">-- Select Status --</option>
      <option value="Present">Present</option>
      <option value="Absent">Absent</option>
    </select>
    <button type="submit">Add Attendance</button>
  </form>

  

  <a href="teacher_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

</body>
</html>
