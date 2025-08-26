<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Login | VAM</title>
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



      background-size: 500% 500%;
      animation: gradientShift 12s ease infinite;
    }

    @keyframes gradientShift {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    .login-container {
      backdrop-filter: blur(15px);
      background: rgba(255, 255, 255, 0.08);
      border-radius: 20px;
      padding: 50px 30px;
      box-shadow: 0 0 30px rgba(0, 255, 195, 0.1);
      width: 90%;
      max-width: 400px;
      color: white;
      border: 1px solid rgba(0, 255, 195, 0.3);
      position: relative;
      transition: box-shadow 0.3s ease;
    }

    .login-container:hover {
      box-shadow: 0 0 40px rgba(0, 255, 195, 0.3);
    }

    .login-container h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: 600;
      font-size: 28px;
      color: #00ffc3;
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
      color: white;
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
      position: relative;
    }

    .back-link a::after {
      content: '';
      position: absolute;
      width: 0%;
      height: 2px;
      left: 0;
      bottom: -2px;
      background: #FFD700;
      transition: 0.3s;
    }

    .back-link a:hover::after {
      width: 100%;
    }

    @media (max-width: 500px) {
      .login-container {
        padding: 40px 25px;
      }
    }
  </style>
</head>
<body>

  <form class="login-container" method="post" action="student_login_process.php">
    <h2><i class="fas fa-user-shield"></i>Student Login</h2>

    <div class="input-box">
      <input type="text" name="username" placeholder="Enter Username" required>
      <i class="fas fa-user"></i>
    </div>

    <div class="input-box">
      <input type="password" name="password" placeholder="Enter Password" required>
      <i class="fas fa-lock"></i>
    </div>

    <button type="submit">Login</button>

    <div class="back-link">
      <a href="cms1_home.html"><i class="fas fa-arrow-left"></i> Back to Home</a>
    </div>
  </form>

</body>
</html>
