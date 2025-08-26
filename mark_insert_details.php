<?php
include 'db.php';

// Delete functionality
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM marks WHERE id = $id");
    header("Location: mark_insert_details.php");
    exit();
}

// Fetch all mark records
$result = mysqli_query($conn, "SELECT * FROM marks ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Marks Details</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    body {
      background: linear-gradient(120deg, #000000, #003333, #000000);
      font-family: 'Poppins', sans-serif;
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
      background: rgba(255, 255, 255, 0.08);
      border-radius: 10px;
      overflow: hidden;
      box-shadow: 0 0 15px rgba(0,255,200,0.2);
    }

    th, td {
      padding: 14px 20px;
      text-align: left;
      border-bottom: 1px solid rgba(255,255,255,0.1);
    }

    th {
      background: #00ffc3;
      color: black;
    }

    tr:hover {
      background: rgba(255,255,255,0.05);
    }

    .btn-edit, .btn-delete {
      padding: 8px 16px;
      border-radius: 20px;
      text-decoration: none;
      font-size: 13px;
      font-weight: bold;
      margin-right: 10px;
    }

    .btn-edit {
      background: #28a745;
      color: white;
    }

    .btn-delete {
      background: crimson;
      color: white;
    }

    .btn-edit:hover, .btn-delete:hover {
      opacity: 0.8;
    }

    .back-link {
      text-align: center;
      margin-top: 30px;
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

<h2>📊 All Student Marks</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Student Name</th>
    <th>Subject</th>
    <th>Marks</th>
    <th>Actions</th>
  </tr>

  <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
      <td><?= $row['id'] ?></td>
      <td><?= htmlspecialchars($row['student_name']) ?></td>
      <td><?= htmlspecialchars($row['subject']) ?></td>
      <td><?= htmlspecialchars($row['marks']) ?></td>
      <td>
        <a class="btn-edit" href="mark_edit.php?id=<?= $row['id'] ?>"><i class="fas fa-edit"></i> Edit</a>
        <a class="btn-delete" href="?delete=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this record?')"><i class="fas fa-trash"></i> Delete</a>
      </td>
    </tr>
  <?php endwhile; ?>
</table>

<div class="back-link">
  <a href="admin_dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
</div>

</body>
</html>
