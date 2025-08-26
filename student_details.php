<?php
include("db.php"); // database connection

// Fetch students
$result = $conn->query("SELECT id, name, username , email, year FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Details | VAM</title>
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
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      background-size: 500% 500%;
      animation: gradientShift 12s ease infinite;
      padding: 40px;
    }

    @keyframes gradientShift {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }

    .container {
    backdrop-filter: blur(15px);
    background: rgba(255, 255, 255, 0.08);
    border-radius: 20px;
    padding: 40px 30px;
    box-shadow: 0 0 30px rgba(0, 255, 195, 0.1);
    width: 100%;           /* as you want */
    max-width: none;       /* 200% ke saath max-width remove karein */
    border: 1px solid rgba(0, 255, 195, 0.3);
    transition: box-shadow 0.3s ease;

    /* Center the wide box */
    position: relative;
    left: 50%;
    transform: translateX(-50%);
}
    h2 {
      text-align: center;
      margin-bottom: 25px;
      font-weight: 600;
      font-size: 26px;
      color: #00ffc3;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 20px;
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 15px;
      text-align: center;
    }

    th {
      background: #00ffc3;
      color: #000;
    }

    tr:nth-child(even) {
      background: rgba(255,255,255,0.1);
    }

    tr:hover {
      background: rgba(0,255,195,0.2);
    }

    td {
      color: #fff;
    }

    .action-btn {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      margin: 2px;
      font-size: 14px;
      transition: 0.3s;
    }

    .edit-btn {
      background: #00ffc3;
      color: #000;
    }
    .edit-btn:hover {
      background: #00cfa1;
    }

    .delete-btn {
      background: #ff4d4d;
      color: #fff;
    }
    .delete-btn:hover {
      background: #cc0000;
    }

    .back-link {
      text-align: center;
      margin-top: 10px;
    }

    .back-link a {
      color: #FFD700;
      text-decoration: none;
      font-size: 15px;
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
  <div class="container">
    <h2><i class="fas fa-users"></i> Student Details</h2>

    <table>
      <tr>
        <th>ID</th>
        <th>Student Name</th>
        <th>Username</th>
        <th>Email</th>
        <th>Year</th>
        <th>Actions</th>
      </tr>
      <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['name']; ?></td>
          <td><?php echo $row['username']; ?></td>
          <td><?php echo $row['email']; ?></td>
          <td><?php echo $row['year']; ?></td>
          <td>
            <a href="edit_student.php?id=<?php echo $row['id']; ?>">
              <button class="action-btn edit-btn"><i class="fas fa-edit"></i> Edit</button>
            </a>
            <a href="delete_student.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this student?');">
              <button class="action-btn delete-btn"><i class="fas fa-trash"></i> Delete</button>
            </a>
          </td>
        </tr>
      <?php } ?>
    </table>

    <div class="back-link">
      <a href="admin_dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
