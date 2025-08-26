<?php
session_start();
include("db.php");

// Validate ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid Student ID.");
}

$id = intval($_GET['id']);

// Delete query
$stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    $message = "Student deleted successfully.";
} else {
    $message = "Error deleting student.";
}

$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Student | CMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Google Fonts + Font Awesome -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
  * {
    margin: 0;
    padding: 0;
    font-family: 'Poppins', sans-serif;
    box-sizing: border-box;
  }
  body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
    background-size: 400% 400%;
    animation: gradientShift 10s ease infinite;
    padding: 20px;
    color: white;
  }
  @keyframes gradientShift {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
  }
  .box {
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(15px);
    padding: 30px;
    border-radius: 20px;
    text-align: center;
    max-width: 400px;
    box-shadow: 0 0 25px rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.3);
  }
  .box h2 {
    margin-bottom: 20px;
    font-size: 24px;
    color: #00ffc3;
  }
  .box p {
    margin-bottom: 25px;
    font-size: 18px;
  }
  .btn {
    display: inline-block;
    padding: 12px 25px;
    margin: 5px;
    color: #000;
    font-weight: 600;
    text-decoration: none;
    border-radius: 30px;
    background: #00ffc3;
    transition: 0.3s;
  }
  .btn:hover {
    background: #00cc9f;
    box-shadow: 0 0 10px #00ffc3;
  }
</style>
</head>
<body>
  <div class="box">
    <h2><i class="fas fa-trash-alt"></i> Delete Student</h2>
    <p><?= htmlspecialchars($message) ?></p>
    <a href="teacher_student_details.php" class="btn"><i class="fas fa-arrow-left"></i> Back to Student List</a>
  </div>
</body>
</html>
