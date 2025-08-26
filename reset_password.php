<?php


include("db.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $username = $_SESSION['teacher_username'];

    // पुराना पासवर्ड चेक करो
    $sql = "SELECT password FROM teachers WHERE username=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row && $row['password'] === $old_pass) {
        // नया पासवर्ड update
        $update_sql = "UPDATE teachers SET password=? WHERE username=?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ss", $new_pass, $username);
        if ($update_stmt->execute()) {
            $message = "✅ Password updated successfully!";
        } else {
            $message = "❌ Error updating password!";
        }
    } else {
        $message = "⚠️ Old password is incorrect!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password | VAM</title>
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

    .reset-container {
    backdrop-filter: blur(15px);
    background: rgba(255, 255, 255, 0.08);
    border-radius: 20px;
    padding: 40px 30px;
    box-shadow: 0 0 30px rgba(0, 255, 195, 0.1);
    width: 200%;           /* as you want */
    max-width: none;       /* 200% ke saath max-width remove karein */
    border: 1px solid rgba(0, 255, 195, 0.3);
    transition: box-shadow 0.3s ease;

    /* Center the wide box */
    position: relative;
    left: 50%;
    transform: translateX(-50%);
}



    .reset-container:hover {
      box-shadow: 0 0 40px rgba(0, 255, 195, 0.3);
    }

    .reset-container h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 600;
      font-size: 26px;
      color: #00ffc3;
    }

    .input-box {
      position: relative;
      margin-bottom: 20px;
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

    .message {
      text-align: center;
      margin-top: 15px;
      font-weight: 600;
      font-size: 14px;
      color: #FFD700;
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
  </style>
</head>
<body>

  <form class="reset-container" method="post">
    <h2><i class="fas fa-key"></i> Reset Password</h2>

    <div class="input-box">
      <input type="password" name="old_password" placeholder="Enter Old Password" required>
      <i class="fas fa-lock"></i>
    </div>

    <div class="input-box">
      <input type="password" name="new_password" placeholder="Enter New Password" required>
      <i class="fas fa-lock"></i>
    </div>

    <button type="submit">Update Password</button>

    <div class="message"><?php echo $message; ?></div>

    <div class="back-link">
      <a href="teacher_dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
  </form>

</body>
</html>
