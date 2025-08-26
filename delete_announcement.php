<?php
include 'db.php';
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "DELETE FROM announcements WHERE id = $id";
    mysqli_query($conn, $query);
}
header("Location: checkoption_announcement.php");
exit();
?>
