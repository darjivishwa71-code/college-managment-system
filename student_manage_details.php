<?php
include 'db.php';

// Handle deletion
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    mysqli_query($conn, "DELETE FROM students WHERE id = $id");
    header("Location: student_manage_details.php");
    exit();
}

// Fetch all students
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);  // ✅ FIX ADDED
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Details | CMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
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
      margin-bottom: 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: rgba(255,255,255,0.05);
      box-shadow: 0 0 15px rgba(0,255,200,0.3);
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 12px 15px;
      text-align: left;
    }
    th {
      background: #00ffc3;
      color: black;
    }
    tr:nth-child(even) {
      background: rgba(255,255,255,0.04);
    }
    tr:hover {
      background: rgba(255,255,255,0.08);
    }
    .action-btn {
      padding: 8px 14px;
      border-radius: 20px;
      text-decoration: none;
      font-weight: bold;
      font-size: 13px;
    }
    .edit-btn {
      background: #28a745;
      color: white;
    }
    .delete-btn {
      background: crimson;
      color: white;
    }
    .edit-btn:hover {
      background: #1f8d3d;
    }
    .delete-btn:hover {
      background: #a30000;
    }
    .back {
      text-align: center;
      margin-top: 30px;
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

  <h2>📋 Student List</h2>

  <table>
    <tr>
      <th>Sr No.</th>
      <th>Full Name</th>
      <th>Email</th>
      <th>Username</th>
      <th>Actions</th>
    </tr>
    <?php if(mysqli_num_rows($result) > 0): ?>
      <?php $i = 1; while($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
          <td><?= htmlspecialchars($row['username'] ?? '') ?></td>

          <td>
            <a href="student_edit.php?id=<?= $row['id'] ?>" class="action-btn edit-btn"><i class="fas fa-edit"></i> Edit</a>
            <a href="?delete_id=<?= $row['id'] ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i> Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="6" style="text-align:center;">No students found</td></tr>
    <?php endif; ?>
  </table>

  <div class="back">
    <a href="admin_dashboard.php">← Back to Dashboard</a>
  </div>

</body>
</html>
