<?php
include 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO staff (name, email, phone, department, username, password) 
              VALUES ('$name', '$email', '$phone', '$department', '$username', '$password')";

    if (mysqli_query($conn, $query)) {
        $message = "✅ Staff inserted successfully!";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Insert Staff | CMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, #000000, #003333, #000000);
      color: white;
      padding: 40px;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
    }
    form {
      max-width: 600px;
      margin: auto;
      background: rgba(255, 255, 255, 0.08);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,255,200,0.3);
      transition: 0.3s ease;
    }
    form:hover {
      transform: translateY(-3px);
      box-shadow: 0 0 25px rgba(0,255,200,0.4);
    }
    input {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: none;
      border-radius: 10px;
      background: rgba(255,255,255,0.1);
      color: white;
    }
    input::placeholder {
      color: #ccc;
    }
    button {
      background: #00ffc3;
      border: none;
      padding: 12px 30px;
      font-weight: bold;
      border-radius: 25px;
      cursor: pointer;
      color: black;
      font-size: 15px;
    }
    .msg {
      text-align: center;
      margin-bottom: 20px;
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
  </style>
</head>
<body>

  <h2>👨‍🏫 Insert Staff Member</h2>

  <?php if ($message): ?>
    <p class="msg"><?= $message ?></p>
  <?php endif; ?>

  <form method="POST">
    <input type="text" name="name" placeholder="Full Name" required>
    <input type="email" name="email" placeholder="Email Address" required>
    <input type="text" name="phone" placeholder="Phone Number" required>
    <input type="text" name="department" placeholder="Department" required>
    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Add Staff</button>
  </form>

  <div class="back">
    <a href="admin_dashboard.php">← Back to Dashboard</a>
  </div>

</body>
</html>
