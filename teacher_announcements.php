<?php

include 'db.php';

/**
 * Resolve logged-in teacher username from session.
 * Tries common keys: teacher_username, teacher, role-based username, or teacher_id -> DB lookup.
 */
$teacher_username = null;

if (isset($_SESSION['teacher_username'])) {
    $teacher_username = $_SESSION['teacher_username'];
} elseif (isset($_SESSION['teacher'])) {
    $teacher_username = $_SESSION['teacher'];
} elseif (isset($_SESSION['username']) && (isset($_SESSION['role']) && $_SESSION['role'] === 'teacher')) {
    $teacher_username = $_SESSION['username'];
} elseif (isset($_SESSION['teacher_id'])) {
    $tid = (int) $_SESSION['teacher_id'];
    $q = mysqli_query($conn, "SELECT username FROM teachers WHERE id=$tid LIMIT 1");
    if ($q && mysqli_num_rows($q) === 1) {
        $r = mysqli_fetch_assoc($q);
        $teacher_username = $r['username'];
    }
}

if (!$teacher_username) {
    // Not logged in properly — send to login
    header("Location: teacher_login.php");
    exit();
}

// Handle insert if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title   = mysqli_real_escape_string($conn, $_POST['title']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // announcements table: (title, message, created_by, created_at default CURRENT_TIMESTAMP)
    $ins = "INSERT INTO announcements (title, message, created_by) 
            VALUES ('$title', '$message', '$teacher_username')";
    mysqli_query($conn, $ins);

    header("Location: teacher_announcements.php");
    exit();
}

// Fetch only this teacher's announcements
$result = mysqli_query(
    $conn,
    "SELECT * FROM announcements WHERE created_by='$teacher_username' ORDER BY created_at DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Teacher - Announcements</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(120deg, #000000, #003333, #000000);
      font-family: 'Poppins', sans-serif;
      color: white;
      padding: 30px;
    }
    h1 { text-align: center; margin-bottom: 20px; color: #FFD700; }
    .announcement-form, .card {
      background: rgba(255, 255, 255, 0.08);
      padding: 20px; border-radius: 15px; margin-bottom: 30px;
      box-shadow: 0 0 10px rgba(0,255,200,0.3); transition: 0.3s ease;
    }
    .announcement-form:hover, .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 0 20px rgba(0,255,200,0.4);
    }
    input, textarea {
      width: 100%; padding: 12px; margin-top: 10px;
      border-radius: 10px; border: none; background: rgba(255,255,255,0.1); color: white;
    }
    button {
      background: #00ffc3; border: none; padding: 10px 25px; border-radius: 25px;
      color: black; cursor: pointer; margin-top: 10px; font-weight: bold; transition: 0.3s;
    }
    button:hover { background: #00e6a8; }
    .card h3 { margin: 0 0 10px; color: yellow; }
    .card .date { color: #ccc; font-size: 13px; margin-top: 8px; }
    .btn-edit, .btn-delete {
      display: inline-block; margin-top: 12px; margin-right: 10px; padding: 8px 16px;
      border-radius: 20px; text-decoration: none; font-weight: bold; font-size: 13px; transition: 0.3s;
    }
    .btn-edit { background: #28a745; color: white; }
    .btn-edit:hover { background: #218838; }
    .btn-delete { background: crimson; color: white; }
    .btn-delete:hover { background: #b31a1a; }
    a.back-link { display: block; text-align: center; margin-top: 30px; color: #FFD700; text-decoration: none; font-size: 14px; }
    a.back-link:hover { text-decoration: underline; }
  </style>
</head>
<body>

  <h1>📢 Add New Announcement</h1>
  <form class="announcement-form" method="post">
    <input type="text" name="title" placeholder="Title" required>
    <textarea name="message" placeholder="Announcement details..." rows="4" required></textarea>
    <button type="submit"><i class="fas fa-plus-circle"></i> Add Announcement</button>
  </form>

  <h1>📋 My Announcements</h1>
  <?php while($row = mysqli_fetch_assoc($result)): ?>
    <div class="card">
      <h3><i class="fas fa-bell"></i> <?= htmlspecialchars($row['title']) ?></h3>
      <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
      <div class="date"><i class="fas fa-calendar-alt"></i>
        <?= date("d M Y, h:i A", strtotime($row['created_at'])) ?>
      </div>
      <small>Created by: <?= htmlspecialchars($row['created_by']) ?></small><br>
      <a href="edit_announcement.php?id=<?= $row['id'] ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
      <a href="delete_announcement.php?id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i> Delete</a>
    </div>
  <?php endwhile; ?>

  <a href="teacher_dashboard.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

</body>
</html>
