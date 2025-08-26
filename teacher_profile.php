<?php

include("db.php"); // Your database connection file



// Fetch teacher data from DB
$sql = "SELECT * FROM teachers WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$teacher = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Profile</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
    /* Animated Gradient Background */
    body {
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(270deg, #0f2027, #203a43, #2c5364);
        background-size: 600% 600%;
        animation: gradientBG 12s ease infinite;
        color: white;
        margin: 0;
        padding: 0;
    }

    @keyframes gradientBG {
        0% {background-position: 0% 50%;}
        50% {background-position: 100% 50%;}
        100% {background-position: 0% 50%;}
    }

    .profile-container {
        max-width: 850px;
        margin: 60px auto;
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(12px);
        padding: 35px;
        border-radius: 15px;
        box-shadow: 0px 0px 25px rgba(0,0,0,0.6);
        text-align: center;
        border: 2px solid transparent;
        animation: glowing 2s linear infinite;
    }

    /* Glowing Border Animation */
    @keyframes glowing {
        0% { border-color: #00ffc8; box-shadow: 0 0 10px #00ffc8; }
        50% { border-color: #ff00aa; box-shadow: 0 0 20px #ff00aa; }
        100% { border-color: #00ffc8; box-shadow: 0 0 10px #00ffc8; }
    }

    .profile-img {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #00ffc8;
        margin-bottom: 20px;
        transition: 0.3s;
    }
    .profile-img:hover {
        transform: scale(1.1);
        box-shadow: 0px 0px 25px #00ffc8;
    }

    h2 {
        color: #00ffc8;
        margin-bottom: 10px;
        font-size: 26px;
    }

    table {
        width: 100%;
        margin-top: 25px;
        border-collapse: collapse;
    }
    table td {
        padding: 14px;
        border-bottom: 1px solid rgba(255,255,255,0.15);
        text-align: left;
        font-size: 16px;
        color: #fff;
    }
    table td:first-child {
        font-weight: 600;
        color: #00ffc8;
        width: 30%;
    }

    /* Back button */
    .back-btn {
        display: inline-block;
        margin-top: 20px;
        padding: 12px 25px;
        background: linear-gradient(135deg, #00ffc8, #00aaff);
        color: #000;
        text-decoration: none;
        font-weight: 600;
        border-radius: 8px;
        transition: 0.3s;
    }
    .back-btn:hover {
        background: linear-gradient(135deg, #00aaff, #00ffc8);
        box-shadow: 0px 0px 15px #00ffc8;
    }
</style>
</head>
<body>

<div class="profile-container">
    <?php if ($teacher && !empty($teacher['photo'])) { ?>
        <img src="<?php echo $teacher['photo']; ?>" alt="Teacher Photo" class="profile-img">
    <?php } else { ?>
        <img src="1teacher.jpg" alt="Teacher Photo" class="profile-img">
    <?php } ?>

    <h2><?php echo $teacher['name'] ?? 'NIKITA'; ?></h2>

    <table>
        <tr>
            <td>Email</td>
            <td><?php echo $teacher['email'] ?? 'patelnikita@gmail.com'; ?></td>
        </tr>
        <tr>
            <td>Phone</td>
            <td><?php echo $teacher['phone'] ?? '8579493478'; ?></td>
        </tr>
        <tr>
            <td>Subject</td>
            <td><?php echo $teacher['subject'] ?? 'C Language'; ?></td>
        </tr>
        <tr>
            <td>Qualification</td>
            <td><?php echo $teacher['qualification'] ?? 'M.sc'; ?></td>
        </tr>
        <tr>
            <td>Username</td>
            <td><?php echo $teacher['username'] ?? 'nikita1'; ?></td>
        </tr>
    </table>

    <a href="teacher_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

</body>
</html>
