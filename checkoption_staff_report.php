<?php
include 'db.php';

// Search functionality
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT * FROM staff WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR department LIKE '%$search%'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Staff Report | CMS</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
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

    .search-box {
      text-align: center;
      margin-bottom: 20px;
    }

    .search-box input[type="text"] {
      width: 300px;
      padding: 10px;
      border-radius: 8px;
      border: none;
      font-size: 16px;
    }

    .table-wrapper {
      overflow-x: auto;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: rgba(255, 255, 255, 0.05);
      box-shadow: 0 0 15px rgba(0,255,200,0.3);
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    th {
      background: #00ffc3;
      color: black;
    }

    tr:hover {
      background: rgba(255, 255, 255, 0.1);
    }

    .btn {
      padding: 8px 16px;
      border-radius: 20px;
      font-size: 13px;
      font-weight: bold;
      text-decoration: none;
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
     a.back-link {
      display: block;
      text-align: center;
      margin-top: 30px;
      color: #FFD700;
      text-decoration: none;
      font-size: 14px;
    }

    a.back-link:hover {
      text-decoration: underline;
    }

  </style>
</head>
<body>

<h2>📋 Staff Report</h2>

<div class="search-box">
  <form method="get">
    <input type="text" name="search" placeholder="Search by name, email or department..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit" class="btn-edit">Search</button>
  </form>
</div>

<div class="table-wrapper">
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Department</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
          <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= htmlspecialchars($row['department']) ?></td>
            <td>
              <a href="edit_staff.php?id=<?= $row['id'] ?>" class="btn btn-edit">Edit</a>
              <a href="delete_staff.php?id=<?= $row['id'] ?>" class="btn btn-delete" onclick="return confirm('Are you sure to delete?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      <?php else: ?>
        <tr>
          <td colspan="5">No staff found.</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
  <a href="admin_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>


</body>
</html>
