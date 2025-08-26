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
  <title>Teacher Attendance Details</title>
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
      color: #00ffc3;
      text-align: center;
      margin-bottom: 25px;
    }
    .form-box {
      background: rgba(255, 255, 255, 0.08);
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 30px;
      box-shadow: 0 0 10px rgba(0,255,200,0.3);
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
      font-weight: bold;
    }
    button:hover {
      background: #00d9a5;
    }
    option {
      background-color: #222;
      color: #00ffc3;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 25px;
    }
    table th, table td {
      padding: 12px;
      text-align: center;
    }
    table th {
      background: #00ffc3;
      color: black;
    }
    table tr:nth-child(even) {
      background: rgba(255,255,255,0.08);
    }
    table tr:nth-child(odd) {
      background: rgba(0,255,200,0.08);
    }
    .btn-edit, .btn-delete {
      display: inline-block;
      margin: 5px;
      padding: 6px 14px;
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
  </style>
</head>
<body>

  <h1>📝 Attendance Details</h1>



  <!-- Attendance Records -->
  <table>
    <tr>
      <th>ID</th>
      <th>Roll No</th>
      <th>Student Name</th>
      <th>Date</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)) { ?>
      <tr>
        <td><?= $row['id']; ?></td>
        <td><?= $row['roll_no']; ?></td>
        <td><?= $row['student_name']; ?></td>
        <td><?= $row['date']; ?></td>
        <td><?= $row['status']; ?></td>
        <td>
          <a href="edit_attendance.php?id=<?= $row['id']; ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
          <a href="delete_attendance.php?id=<?= $row['id']; ?>" class="btn-delete" onclick="return confirm('Delete this record?')"><i class="fas fa-trash"></i> Delete</a>
        </td>
      </tr>
    <?php } ?>
  </table>

  <a href="teacher_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

</body>
</html>
