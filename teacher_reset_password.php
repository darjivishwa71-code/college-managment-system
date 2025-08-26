<?php
session_start();
$error = '';
$success = '';
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}
if (isset($_SESSION['success'])) {
    $success = $_SESSION['success'];
    unset($_SESSION['success']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher Reset Password | VAM</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Google Font + Font Awesome -->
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
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      background-size: 400% 400%;
      animation: gradientShift 10s ease infinite;
    }

    @keyframes gradientShift {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    .reset-container {
      backdrop-filter: blur(15px);
      background: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      padding: 50px 30px;
      box-shadow: 0 0 25px rgba(255, 255, 255, 0.1);
      width: 90%;
      max-width: 400px;
      color: white;
      border: 1px solid rgba(255,255,255,0.3);
      position: relative;
    }

    .reset-container h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 600;
      font-size: 28px;
    }

    .error-message {
      background-color: rgba(255, 0, 0, 0.2);
      color: #ff4c4c;
      padding: 10px;
      border-radius: 8px;
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
      box-shadow: 0 0 10px rgba(255, 0, 0, 0.3);
    }

    .success-message {
      background-color: rgba(0, 255, 100, 0.2);
      color: #00ff9d;
      padding: 10px;
      border-radius: 8px;
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
      box-shadow: 0 0 10px rgba(0, 255, 150, 0.3);
    }

    .input-box {
      position: relative;
      margin-bottom: 25px;
    }

    .input-box input {
      width: 100%;
      padding: 14px 40px 14px 15px;
      border: none;
      outline: none;
      border-radius: 10px;
      background: rgba(255,255,255,0.2);
      color: white;
      font-size: 15px;
      transition: 0.3s;
    }

    .input-box input::placeholder {
      color: #ddd;
    }

    .input-box input:focus {
      border: 2px solid #00ffc3;
      box-shadow: 0 0 10px #00ffc3;
    }

    .input-box i {
      position: absolute;
      right: 15px;
      top: 14px;
      color: #ccc;
      font-size: 18px;
      transition: 0.3s;
    }

    .input-box input:focus + i {
      color: #00ffc3;
      transform: scale(1.2);
    }

    button {
      width: 100%;
      padding: 14px;
      background: #00ffc3;
      color: #000;
      font-weight: bold;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-size: 16px;
      transition: 0.3s;
    }

    button:hover {
      background: #00cc9f;
      box-shadow: 0 0 15px #00ffc3;
    }

    .back-link {
      text-align: center;
      margin-top: 20px;
    }

    .back-link a {
      color: #FFD700;
      text-decoration: none;
      font-size: 14px;
    }

    .back-link a:hover {
      text-decoration: underline;
    }

    @media (max-width: 500px) {
      .reset-container {
        padding: 40px 25px;
      }
    }
  </style>
</head>
<body>

  <form class="reset-container" method="post" action="teacher_reset_password_process.php">
    <h2><i class="fas fa-unlock-alt"></i> Reset Password</h2>

    <?php if($error): ?>
      <div class="error-message">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <?php if($success): ?>
      <div class="success-message">
        <?= $success ?>
      </div>
    <?php endif; ?>

    <div class="input-box">
      <input type="text" name="username" placeholder="Enter Username / Email" required>
      <i class="fas fa-user"></i>
    </div>
    
<div class="input-box">
  <input type="password" name="old_password" placeholder="Enter Old Password" required>
  <i class="fas fa-lock"></i>
</div>

    <div class="input-box">
      <input type="password" name="new_password" placeholder="Enter New Password" required>
      <i class="fas fa-lock"></i>
    </div>

    <div class="input-box">
      <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
      <i class="fas fa-lock"></i>
    </div>

    <button type="submit">Reset Password</button>

    <div class="back-link">
      <a href="teacher_login.php"><i class="fas fa-arrow-left"></i> Back to Login</a>
    </div>
  </form>

</body>
</html>
