<?php
include 'db.php';

// Handle insert if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $query = "INSERT INTO announcement (title, description, created_at) VALUES ('$title', '$description', NOW())";
    mysqli_query($conn, $query);
    header("Location: admin_announcements.php"); // refresh after insert
    exit();
}

// Get announcements
$result = mysqli_query($conn, "SELECT * FROM announcement ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Announcements</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg, #000000, #003333, #000000);
      font-family: 'Poppins', sans-serif;
      color: white;
      padding: 30px;
    }
    h1 {
      text-align: center;
      margin-bottom: 20px;
      color: #FFD700;
    }
    .announcement-form, .card {
      background: rgba(255, 255, 255, 0.08);
      padding: 20px;
      border-radius: 15px;
      margin-bottom: 30px;
      box-shadow: 0 0 10px rgba(0,255,200,0.3);
      transition: 0.3s ease;
    }
    .announcement-form:hover, .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 20px rgba(0,255,200,0.4);
    }
    input, textarea {
      width: 100%;
      padding: 12px;
      margin-top: 10px;
      border-radius: 10px;
      border: none;
      background: rgba(255,255,255,0.1);
      color: white;
      font-size: 15px;
    }
    button {
      background: #00ffc3;
      border: none;
      padding: 10px 25px;
      border-radius: 25px;
      color: black;
      cursor: pointer;
      margin-top: 10px;
      font-weight: bold;
      transition: 0.3s;
    }
    button:hover {
      background: #00e6a8;
    }
    .card h3 {
      margin: 0 0 10px;
      color: yellow;
    }
    .card .date {
      color: #ccc;
      font-size: 13px;
      margin-top: 8px;
    }
    .btn-edit, .btn-delete {
      display: inline-block;
      margin-top: 12px;
      margin-right: 10px;
      padding: 8px 16px;
      border-radius: 20px;
      text-decoration: none;
      font-weight: bold;
      font-size: 13px;
      transition: 0.3s;
    }
    .btn-edit { background: #28a745; color: white; }
    .btn-edit:hover { background: #218838; }
    .btn-delete { background: crimson; color: white; }
    .btn-delete:hover { background: #b31a1a; }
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

  

  <h1>📋 All Announcements</h1>
  <?php while($row = mysqli_fetch_assoc($result)): ?>
    <div class="card">
      <h3><i class="fas fa-bell"></i> <?= htmlspecialchars($row['title']) ?></h3>
      <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
      <div class="date"><i class="fas fa-calendar-alt"></i> <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?></div>
      <a href="edit_announcement.php?id=<?= $row['id'] ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
      <a href="delete_announcement.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i> Delete</a>
    </div>
  <?php endwhile; ?>

  <a href="admin_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

</body>
</html>
