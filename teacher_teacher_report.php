<?php
session_start();
include("db.php");

// Teachers table से data लाना
$sql = "SELECT * FROM teachers ORDER BY name ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Report | CMS</title>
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
      max-width: 1000px;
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

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    th, td {
      padding: 12px 15px;
      border-bottom: 1px solid rgba(255,255,255,0.2);
      text-align: center;
    }

    th {
      background: rgba(0, 255, 195, 0.2);
      color: #00ffc3;
      font-weight: bold;
    }

    tr:hover {
      background: rgba(255,255,255,0.1);
    }

    .btn {
      display: inline-block;
      padding: 6px 12px;
      margin: 2px;
      border-radius: 6px;
      font-size: 14px;
      text-decoration: none;
      color: #000;
      font-weight: bold;
      transition: 0.3s;
    }
    .btn-edit { background: #ffd700; }
    .btn-edit:hover { background: #e6c200; box-shadow: 0 0 10px #ffd700; }
    .btn-delete { background: #ff4c4c; }
    .btn-delete:hover { background: #e60000; box-shadow: 0 0 10px #ff4c4c; }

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
</style>
</head>
<body>
    <div class="container">
        <h2><i class="fas fa-chalkboard-teacher"></i> Teacher Report</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            <?php
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['name']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['email']}</td>
                        <td>
                            <a href='edit_teacher.php?id={$row['id']}' class='btn btn-edit'>Edit</a>
                            <a href='delete_teacher.php?id={$row['id']}' class='btn btn-delete' onclick=\"return confirm('Are you sure you want to delete this teacher?');\">Delete</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No teacher records found</td></tr>";
            }
            ?>
        </table>

        <div class="back-link">
            <a href="cms1_home.html"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>
</body>
</html>
