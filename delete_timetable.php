<?php
include 'db_connect.php';
$id = $_GET['id'];
mysqli_query($conn, "DELETE FROM teacher_timetable WHERE id = $id");
header("Location: teacher_timetable.php");
?>
