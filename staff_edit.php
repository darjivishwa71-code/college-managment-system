<?php
session_start();
include("db.php");

$successMessage = "";

if (!isset($_GET['id'])) {
    die("Invalid Request");
}
$id = intval($_GET['id']);

// staff details लाना
$sql = "SELECT * FROM staff WHERE id=$id";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) == 0) {
    die("No Staff Found");
}
$staff = mysqli_fetch_assoc($result);

// form submit हुआ है
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $update = "UPDATE staff 
               SET name='$name', username='$username', email='$email', phone='$phone' 
               WHERE id=$id";

    if (mysqli_query($conn, $update)) {
        $successMessage = "✅ Staff updated successfully!";
        // Refresh updated data
        $sql = "SELECT * FROM staff WHERE id=$id";
        $result = mysqli_query($conn, $sql);
        $staff = mysqli_fetch_assoc($result);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Staff | CMS</title>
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
    <h2>✏️ Edit Staff</h2>

    <?php if ($successMessage): ?>
      <div class="success"><?= $successMessage ?></div>
    <?php endif; ?>

    <form method="post">
      <input type="text" name="name" value="<?= $staff['name'] ?>" placeholder="Full Name" required>
      <input type="text" name="username" value="<?= $staff['username'] ?>" placeholder="Username" required>
      <input type="email" name="email" value="<?= $staff['email'] ?>" placeholder="Email Address" required>
      <input type="text" name="phone" value="<?= $staff['phone'] ?>" placeholder="Phone Number" required>
      <button type="submit">Update Staff</button>
    </form>

    <div class="back">
      <a href="checkoption_staff_report.php">← Back to Staff Report</a>
    </div>
  </div>

</body>
</html>
