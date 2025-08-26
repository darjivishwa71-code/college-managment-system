<?php
include 'db.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $update = "UPDATE announcements SET title='$title', description='$description' WHERE id=$id";
    mysqli_query($conn, $update);

    header("Location: checkoption_announcement.php");
    exit();
}

$query = "SELECT * FROM announcement WHERE id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Announcement</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #0f0c29;
      color: white;
      padding: 40px;
    }

    form {
      background: rgba(255,255,255,0.1);
      padding: 30px;
      max-width: 600px;
      margin: auto;
      border-radius: 15px;
    }

    input, textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: none;
      border-radius: 10px;
      background: rgba(255,255,255,0.2);
      color: white;
    }

    button {
      background: #00ffc8;
      border: none;
      padding: 12px 30px;
      font-weight: bold;
      border-radius: 25px;
      cursor: pointer;
      color: black;
    }

    a {
      display: block;
      margin-top: 20px;
      text-align: center;
      color: #FFD700;
      text-decoration: none;
    }
  </style>
</head>
<body>

  <h2 style="text-align:center;">Edit Announcement</h2>
  <form method="post">
    <input type="text" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>
    <textarea name="description" rows="5" required><?= htmlspecialchars($row['description']) ?></textarea>
    <button type="submit">Update</button>
  </form>

  <a href="checkoption_announcement.php">← Back to Announcements</a>

</body>
</html>
