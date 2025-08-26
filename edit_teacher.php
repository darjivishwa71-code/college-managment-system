<?php
session_start();
include("db.php");

// अगर id pass नहीं हुई तो redirect
if (!isset($_GET['id'])) {
    header("Location: teacher_teacher_report.php");
    exit();
}

$id = intval($_GET['id']);

// Teacher details लाना
$sql = "SELECT * FROM teachers WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    echo "Teacher not found!";
    exit();
}

$teacher = mysqli_fetch_assoc($result);

// अगर form submit हुआ
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $update_sql = "UPDATE teachers SET name='$name', username='$username', email='$email' WHERE id=$id";
    if (mysqli_query($conn, $update_sql)) {
        header("Location: teacher_teacher_report.php?msg=updated");
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Teacher | CMS</title>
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
      padding: 30px;
    }

    @keyframes gradientShift {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    .container {
      backdrop-filter: blur(15px);
      background: rgba(255, 255, 255, 0.1);
      border-radius: 20px;
      padding: 30px;
      box-shadow: 0 0 25px rgba(255, 255, 255, 0.1);
      width: 95%;
      max-width: 500px;
      color: white;
      border: 1px solid rgba(255,255,255,0.3);
    }

    h2 {
      text-align: center;
      margin-bottom: 20px;
      font-weight: 600;
      font-size: 28px;
      color: #00ffc3;
    }

    form {
      display: flex;
      flex-direction: column;
    }

    label {
      margin: 10px 0 5px;
      font-weight: 500;
    }

    input {
      padding: 10px;
      border-radius: 8px;
      border: none;
      outline: none;
      font-size: 15px;
      margin-bottom: 15px;
    }

    .btn-submit {
      padding: 12px;
      border: none;
      border-radius: 8px;
      background: #00ffc3;
      color: #000;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }

    .btn-submit:hover {
      background: #00d1a3;
      box-shadow: 0 0 15px #00ffc3;
    }

    .back-link {
      text-align: center;
      margin-top: 15px;
    }

    .back-link a {
      color: #FFD700;
      text-decoration: none;
      font-size: 14px;
    }

    .back-link a:hover {
      text-decoration: underline;
    }
</style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-user-edit"></i> Edit Teacher</h2>

        <form method="POST">
            <label for="name">Name</label>
            <input type="text" name="name" id="name" value="<?php echo $teacher['name']; ?>" required>

            <label for="username">Username</label>
            <input type="text" name="username" id="username" value="<?php echo $teacher['username']; ?>" required>

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo $teacher['email']; ?>" required>

            <button type="submit" class="btn-submit">Update Teacher</button>
        </form>

        <div class="back-link">
            <a href="teacher_teacher_report.php"><i class="fas fa-arrow-left"></i> Back to Teacher Report</a>
        </div>
    </div>
</body>
</html>
