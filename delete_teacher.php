<?php
include("db.php");
session_start();

if (!isset($_GET['id'])) {
    die("❌ Teacher ID not provided.");
}

$id = intval($_GET['id']); // safe integer id

// Delete teacher
$sql = "DELETE FROM teachers WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>
            alert('✅ Teacher deleted successfully!');
            window.location='checkoption_staff_report.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Error deleting teacher');
            window.location='checkoption_staff_report.php';
          </script>";
}
?>
