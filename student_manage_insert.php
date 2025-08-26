<?php
include 'db.php';

$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $roll = mysqli_real_escape_string($conn, $_POST['roll']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "INSERT INTO students (name, roll, email, username, password)
              VALUES ('$name', '$roll', '$email', '$username', '$password')";

    if (mysqli_query($conn, $query)) {
        $successMessage = "✅ Student inserted successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Insert Student | CMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, #000000, #003333, #000000);
      color: white;
      padding: 40px;
    }
    .form-container {
      max-width: 600px;
      margin: auto;
      background: rgba(255,255,255,0.08);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,255,200,0.3);
    }
    .form-container:hover {
      transform: translateY(-2px);
      box-shadow: 0 0 25px rgba(0,255,200,0.4);
    }
    h2 {
      text-align: center;
      margin-bottom: 25px;
    }
    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 10px;
      border: none;
      background: rgba(255,255,255,0.15);
      color: white;
      font-size: 14px;
    }
    input::placeholder {
      color: #ccc;
    }
    input:focus {
      outline: none;
      box-shadow: 0 0 10px #00ffc8;
      border: 1px solid #00ffc8;
    }
    button {
      background: #00ffc8;
      color: black;
      border: none;
      padding: 12px 25px;
      font-weight: bold;
      border-radius: 25px;
      cursor: pointer;
      display: block;
      margin: auto;
      transition: 0.3s ease;
    }
    button:hover {
      background: #00ddaa;
    }
    .success {
      text-align: center;
      margin-bottom: 20px;
      color: #00ffc8;
      font-weight: bold;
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
  </style>
</head>
<body>

  <div class="form-container">
    <h2>🎓 Insert Student</h2>

    <?php if ($successMessage): ?>
      <div class="success"><?= $successMessage ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="text" name="roll" placeholder="Roll Number" required>
      <input type="email" name="email" placeholder="Email Address" required>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit">Insert Student</button>
    </form>

    <div class="back">
      <a href="admin_dashboard.php">← Back to Dashboard</a>
    </div>
  </div>

</body>
</html>
