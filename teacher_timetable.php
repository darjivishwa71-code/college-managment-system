<?php
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Teacher Timetable</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364, #0f2027);
        background-size: 400% 400%;
        animation: gradientBG 12s ease infinite;
        color: white;
    }

    @keyframes gradientBG {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    .container {
        max-width: 1100px;
        margin: 80px auto;
        padding: 30px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 15px;
        backdrop-filter: blur(12px);
        box-shadow: 0px 8px 25px rgba(0,0,0,0.5);
        border: 2px solid rgba(255,255,255,0.2);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #00ffc8;
        font-size: 26px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        display: none; /* initially hidden */
    }

    th, td {
        padding: 14px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }

    th {
        background: rgba(0, 255, 200, 0.2);
        color: #00ffc8;
        font-weight: 600;
    }

    td {
        color: #fff;
    }

    /* Dropdown */
    .semester-select {
        display: block;
        margin: 0 auto 25px auto;
        padding: 12px;
        font-size: 16px;
        border-radius: 8px;
        border: none;
        background: #00ffc8;
        color: #1a4d42ff;
        font-weight: 600;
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

<div class="container">
    <h2>📅 Teacher Timetable (Semester Wise)</h2>

    <!-- Dropdown to select semester -->
    <select id="semester" class="semester-select" onchange="showTable()">
        <option value="">-- Select Semester --</option>
        <option value="sem1">Semester 1</option>
        <option value="sem2">Semester 2</option>
        <option value="sem3">Semester 3</option>
        <option value="sem4">Semester 4</option>
    </select>

    <!-- Semester 1 Timetable -->
    <table id="sem1">
        <tr>
            <th>Day</th>
            <th>09:00 - 10:00</th>
            <th>10:00 - 11:00</th>
            <th>11:00 - 12:00</th>
            <th>01:00 - 02:00</th>
            <th>02:00 - 03:00</th>
        </tr>
        <tr><td>Monday</td><td>Communication Skill</td><td>Understanding India</td><td>Computer Organization</td><td>Break</td><td>Practical - C</td></tr>
        <tr><td>Tuesday</td><td>MS Office</td><td>C Language</td><td>DBMS</td><td>Break</td><td>Maths</td></tr>
        <tr><td>Wednesday</td><td>DBMS</td><td>Maths</td><td>Communication Skill</td><td>Break</td><td>C Language</td></tr>
        <tr><td>Thursday</td><td>Computer Org</td><td>MS Office</td><td>C Language</td><td>Break</td><td>DBMS</td></tr>
        <tr><td>Friday</td><td>Maths</td><td>Practical-C</td><td>Communication Skill</td><td>Break</td><td>Understanding India</td></tr>
    </table>

    <!-- Semester 2 Timetable -->
    <table id="sem2">
        <tr>
            <th>Day</th><th>9:00-10:00</th><th>10:00-11:00</th><th>11:00-12:00</th><th>01:00-02:00</th><th>02:00-03:00</th>
        </tr>
        <tr><td>Monday</td><td>CS</td><td>E-Commerce</td><td>Advance C</td><td>Break</td><td>Practical - Internet</td></tr>
        <tr><td>Tuesday</td><td>Maths</td><td>Internet & Web</td><td>Practical - Adv C</td><td>Break</td><td>E-Commerce</td></tr>
        <tr><td>Wednesday</td><td>CS</td><td>Advance C</td><td>Maths</td><td>Break</td><td>Internet & Web</td></tr>
        <tr><td>Thursday</td><td>E-Commerce</td><td>Practical-Adv C</td><td>Internet & Web</td><td>Break</td><td>CS</td></tr>
        <tr><td>Friday</td><td>Advance C</td><td>Maths</td><td>Practical-Internet</td><td>Break</td><td>E-Commerce</td></tr>
    </table>

    <!-- Semester 3 Timetable -->
    <table id="sem3">
        <tr>
            <th>Day</th><th>9-10</th><th>10-11</th><th>11-12</th><th>1-2</th><th>2-3</th>
        </tr>
        <tr><td>Monday</td><td>ES</td><td>HE</td><td>CN</td><td>Break</td><td>DS</td></tr>
        <tr><td>Tuesday</td><td>RDBMS</td><td>Practical-DS</td><td>Practical-RDBMS</td><td>Break</td><td>CS</td></tr>
        <tr><td>Wednesday</td><td>CN</td><td>DS</td><td>RDBMS</td><td>Break</td><td>HE</td></tr>
        <tr><td>Thursday</td><td>Practical-DS</td><td>CS</td><td>DS</td><td>Break</td><td>Practical-RDBMS</td></tr>
        <tr><td>Friday</td><td>HE</td><td>CN</td><td>ES</td><td>Break</td><td>RDBMS</td></tr>
    </table>

    <!-- Semester 4 Timetable -->
    <table id="sem4">
        <tr>
            <th>Day</th><th>9-10</th><th>10-11</th><th>11-12</th><th>1-2</th><th>2-3</th>
        </tr>
        <tr><td>Monday</td><td>PDRA</td><td>SAD</td><td>Python</td><td>Break</td><td>PHP</td></tr>
        <tr><td>Tuesday</td><td>Practical-Python</td><td>CS</td><td>SAD</td><td>Break</td><td>Practical-PHP</td></tr>
        <tr><td>Wednesday</td><td>Python</td><td>PHP</td><td>PDRA</td><td>Break</td><td>SAD</td></tr>
        <tr><td>Thursday</td><td>CS</td><td>Practical-Python</td><td>PHP</td><td>Break</td><td>Practical-PHP</td></tr>
        <tr><td>Friday</td><td>SAD</td><td>PDRA</td><td>Python</td><td>Break</td><td>CS</td></tr>
    </table>

    <a href="teacher_dashboard.php" class="back-btn">⬅ Back to Dashboard</a>
</div>

<script>
function showTable() {
    var sem = document.getElementById("semester").value;
    var tables = document.querySelectorAll("table");
    tables.forEach(t => t.style.display = "none"); // hide all
    if (sem) document.getElementById(sem).style.display = "table"; // show selected
}
</script>

</body>
</html>
