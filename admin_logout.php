<?php
session_start();
session_unset();
session_destroy();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Logging Out...</title>
  <!-- 2 second ke baad home page pe redirect karega -->
  <meta http-equiv="refresh" content="2;url=http://localhost/cms1_projects/">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      flex-direction: column;
      text-align: center;
    }

    .logout-box {
      background: rgba(255,255,255,0.08);
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0,255,200,0.3);
      animation: fadeOut 2s ease-in-out forwards;
    }

    @keyframes fadeOut {
      0% { opacity: 1; transform: scale(1); }
      100% { opacity: 0.4; transform: scale(1.05); }
    }

    .logout-box h2 {
      margin-bottom: 10px;
    }

    .logout-box i {
      font-size: 50px;
      margin-bottom: 15px;
      color: #00ffc3;
    }

    .redirect-note {
      font-size: 14px;
      margin-top: 15px;
      color: #FFD700;
    }
  </style>
</head>
<body>

  <div class="logout-box">
    <i class="fas fa-sign-out-alt"></i>
    <h2>Logging out...</h2>
    <p class="redirect-note">Redirecting you to Home page</p>
  </div>

</body>
</html>
