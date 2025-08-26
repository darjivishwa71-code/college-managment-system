<?php
include 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student = mysqli_real_escape_string($conn, $_POST['student']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $marks = intval($_POST['marks']);
    $semester = mysqli_real_escape_string($conn, $_POST['semester']);

    $query = "INSERT INTO marks (student_name, subject, marks, semester) VALUES ('$student', '$subject', $marks, '$semester')";
    if (mysqli_query($conn, $query)) {
        $message = "✅ Marks inserted successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Insert Marks | CMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, #000000, #003333, #000000);
      color: white;
      padding: 40px;
    }

    .form-box {
      background: rgba(255,255,255,0.08);
      padding: 30px;
      max-width: 600px;
      margin: auto;
      border-radius: 15px;
      box-shadow: 0 0 20px rgba(0,255,200,0.3);
      transition: 0.3s ease;
    }

    .form-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 30px rgba(0,255,200,0.4);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    input, select {
      width: 95%;
      padding: 12px;
      margin-bottom: 15px;
      border: none;
      border-radius: 10px;
      background: rgba(255,255,255,0.2);
      color: white;
      font-size: 14px;
    }

    input::placeholder {
      color: #ccc;
    }

    button {
      background: #00ffc3;
      color: black;
      font-weight: bold;
      padding: 12px 25px;
      border: none;
      border-radius: 25px;
      width: 100%;
      cursor: pointer;
      font-size: 16px;
      transition: 0.3s;
    }

    button:hover {
      background: #00cc9f;
      box-shadow: 0 0 15px #00ffc3;
    }

    .message {
      text-align: center;
      margin-bottom: 15px;
      color: #FFD700;
    }

    .back {
      text-align: center;
      margin-top: 20px;
    }

    .back a {
      color: #FFD700;
      text-decoration: none;
    }

    .back a:hover {
      text-decoration: underline;
    }
     <style>
  select {
    background-color: rgba(255, 255, 255, 0.1);
    color: #fff;
    border-radius: 10px;
    padding: 10px;
  }

  option {
    background-color: #222; /* dropdown option background */
    color: #00ffc3;         /* text color of options */
  }
</style>

  </style>
</head>
<body>

  <div class="form-box">
    <h2>🎯 Insert Student Marks</h2>

    <?php if ($message): ?>
      <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="text" name="student" placeholder="Student Name" required>
      <input type="text" name="subject" placeholder="Subject" required>
      <input type="number" name="marks" placeholder="Marks Obtained" min="0" max="100" required>
      <select name="semester" required>
        <option value="">-- Select Semester --</option>
        <option value="Semester 1">Semester 1</option>
        <option value="Semester 2">Semester 2</option>
        <option value="Semester 3">Semester 3</option>
        <option value="Semester 4">Semester 4</option>
        <option value="Semester 5">Semester 5</option>
        <option value="Semester 6">Semester 6</option>
      </select>
      <button type="submit">Insert Marks</button>
    </form>
  </div>

  <div class="back">
    <a href="admin_dashboard.php">← Back to Dashboard</a>
  </div>

</body>
</html>
