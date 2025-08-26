<?php
include("db.php");
session_start();

if (!isset($_GET['id'])) {
    die("Student ID not provided.");
}

$id = intval($_GET['id']);

// Fetch student details
$sql = "SELECT * FROM students WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Student not found!");
}

$student = $result->fetch_assoc();

// Update student details
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = $_POST['name'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $year     = $_POST['year'];

    $update_sql = "UPDATE students SET  name=?, username=?, email=?, year=? WHERE id=?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssssi", $name, $username, $email, $year, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Student updated successfully!'); window.location='student_manage_details.php';</script>";
    } else {
        echo "<script>alert('Error updating student');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Student | CMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, #000000, #003333, #000000);
      color: white;
      padding: 40px;
    }
    .container {
      width: 50%;
      margin: 0 auto;
      background: rgba(255,255,255,0.05);
      padding: 25px;
      border-radius: 12px;
      box-shadow: 0 0 15px rgba(0,255,200,0.3);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
      color: #00ffc3;
    }
    label {
      font-weight: 600;
      display: block;
      margin-bottom: 6px;
    }
    input, select {
      width: 100%;
      padding: 12px;
      margin-bottom: 18px;
      border: none;
      border-radius: 8px;
      background: rgba(255,255,255,0.1);
      color: white;
      font-size: 14px;
    }
    input:focus, select:focus {
      outline: none;
      box-shadow: 0 0 8px #00ffc3;
    }
    button {
      background: #00ffc3;
      color: black;
      padding: 12px 20px;
      border: none;
      border-radius: 25px;
      cursor: pointer;
      font-size: 15px;
      font-weight: 600;
      margin-right: 10px;
      transition: 0.3s;
    }
    button:hover {
      background: #00b386;
      color: white;
    }
    .back-btn {
      background: crimson;
      color: white;
    }
    .back-btn:hover {
      background: #a30000;
    }
    
  </style>
</head>
<body>
<div class="container">
  <h2>✏️ Edit Student</h2>
  <form method="POST">


      <label>Full Name</label>
      <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>

      <label>Username</label>
      <input type="text" name="username" value="<?php echo htmlspecialchars($student['username']); ?>" required>

      <label>Email</label>
      <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>

      <label>Year</label>
      <select name="year" required>
          <option value="1" <?php if ($student['year']=="1") echo "selected"; ?>>1st Year</option>
          <option value="2" <?php if ($student['year']=="2") echo "selected"; ?>>2nd Year</option>
          <option value="3" <?php if ($student['year']=="3") echo "selected"; ?>>3rd Year</option>
      </select>

      <button type="submit">Update</button>
      <a href="student_manage_details.php"><button type="button" class="back-btn">Back</button></a>
  </form>
</div>
</body>
</html>
