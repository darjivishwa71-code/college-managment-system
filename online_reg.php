<?php
include 'db.php';

$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO online_reg (name, email, username, password) 
              VALUES ('$name', '$email', '$username', '$password')";
    if (mysqli_query($conn, $query)) {
        $success = "✅ Registration successful!";
    } else {
        $success = "❌ Error: Could not register.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Online Registration | VAM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(120deg, #000000, #003333, #000000);
      color: white;
      padding: 40px;
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
    }

    form {
      max-width: 500px;
      margin: auto;
      background: rgba(255,255,255,0.08);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,255,200,0.3);
      transition: 0.3s ease;
    }

    form:hover {
      box-shadow: 0 0 25px rgba(0,255,200,0.5);
    }

    input {
      width: 95%;
      padding: 12px;
      margin-bottom: 18px;
      border: none;
      border-radius: 10px;
      background: rgba(255,255,255,0.1);
      color: white;
      font-size: 14px;
    }

    input::placeholder {
      color: #ccc;
    }

    button {
      width: 100%;
      padding: 12px;
      background: #00ffc3;
      color: black;
      font-weight: bold;
      border: none;
      border-radius: 25px;
      font-size: 16px;
      cursor: pointer;
    }

    button:hover {
      background: #00cc9f;
    }

    .message {
      text-align: center;
      margin-top: 20px;
      color: #00ffc3;
      font-weight: bold;
    }

    .back-link {
      text-align: center;
      margin-top: 20px;
    }

    .back-link a {
      color: #FFD700;
      text-decoration: none;
    }

    .back-link a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>

<h2><i class="fas fa-user-plus"></i> Online Registration</h2>

<form method="POST">
  <input type="text" name="name" placeholder="Full Name" required>
  <input type="email" name="email" placeholder="Email Address" required>
  <input type="text" name="username" placeholder="Create Username" required>
  <input type="password" name="password" placeholder="Create Password" required>
  <button type="submit">Register</button>
</form>

<?php if ($success): ?>
  <div class="message"><?= $success ?></div>
<?php endif; ?>

<div class="back-link">
  <a href="admin_dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

</body>
</html>
