<?php
include("db.php");

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = intval($_GET['id']);
$query = "SELECT * FROM timetable WHERE id=$id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    die("Record not found!");
}

if (isset($_POST['update'])) {
    $day = $_POST['day'];
    $time = $_POST['time'];
    $subject = $_POST['subject'];
    $faculty = $_POST['faculty'];

    $update = "UPDATE timetable SET day='$day', time='$time', subject='$subject', faculty='$faculty' WHERE id=$id";
    if (mysqli_query($conn, $update)) {
        header("Location: checkoption_timetable_view.php");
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
    <title>Edit Timetable</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #000000, #1a1a1a);
            color: #f5f5f5;
            text-align: center;
            padding: 50px;
        }
        .form-container {
            background: #111;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            margin: auto;
            box-shadow: 0 0 20px rgba(255, 215, 0, 0.5);
        }
        h2 {
            color: gold;
            margin-bottom: 20px;
        }
        input {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            outline: none;
        }
        button {
            background: gold;
            color: black;
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: bold;
        }
        button:hover {
            background: #d4af37;
        }
        a {
            display: inline-block;
            margin-top: 15px;
            color: gold;
            text-decoration: none;
        }
        a:hover {
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Timetable Entry</h2>
        <form method="post">
            <input type="text" name="day" value="<?= $row['day'] ?>" placeholder="Day" required><br>
            <input type="text" name="time" value="<?= $row['time'] ?>" placeholder="Time" required><br>
            <input type="text" name="subject" value="<?= $row['subject'] ?>" placeholder="Subject" required><br>
            <input type="text" name="faculty" value="<?= $row['faculty'] ?>" placeholder="Faculty" required><br>
            <button type="submit" name="update">Update</button>
        </form>
        <a href="checkoption_timetable_view.php">⬅ Back to Timetable</a>
    </div>
</body>
</html>
