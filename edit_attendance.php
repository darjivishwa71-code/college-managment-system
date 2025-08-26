<?php
include 'db.php';

// Get record by ID
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM attendance WHERE id = $id");
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        die("Record not found!");
    }
} else {
    die("Invalid request!");
}

// Update record
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roll_no = mysqli_real_escape_string($conn, $_POST['roll_no']);
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $date = mysqli_real_escape_string($conn, $_POST['date']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $query = "UPDATE attendance 
              SET roll_no='$roll_no', student_name='$student_name', date='$date', status='$status'
              WHERE id=$id";

    if (mysqli_query($conn, $query)) {
        header("Location: teacher_attendance_insert.php?msg=updated");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Attendance</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg, #000000, #003333, #000000);     
      font-family: 'Poppins', sans-serif;
      color: white;
      padding: 30px;
    }
    .form-box {
      background: rgba(255, 255, 255, 0.08);
      padding: 20px;
      border-radius: 15px;
      box-shadow: 0 0 10px rgba(0,255,200,0.3);
      max-width: 500px;
      margin: auto;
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
    h1 {
      text-align: center;
      color: #FFD700;
    }
    a.back-link {
      display: block;
      text-align: center;
      margin-top: 20px;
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

  <h1>✏️ Edit Attendance</h1>
  <form class="form-box" method="post">
    <input type="text" name="roll_no" value="<?= htmlspecialchars($row['roll_no']) ?>" required>
    <input type="text" name="student_name" value="<?= htmlspecialchars($row['student_name']) ?>" required>
    <input type="date" name="date" value="<?= htmlspecialchars($row['date']) ?>" required>
    <select name="status" required>
      <option value="Present" <?= $row['status'] === 'Present' ? 'selected' : '' ?>>Present</option>
      <option value="Absent" <?= $row['status'] === 'Absent' ? 'selected' : '' ?>>Absent</option>
    </select>
    <button type="submit">Update Attendance</button>
  </form>

  <a href="teacher_attendance_insert.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Attendance</a>

</body>
</html>
