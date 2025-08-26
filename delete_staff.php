<?php
include("db.php");
session_start();

if (!isset($_GET['id'])) {
    die("❌ Staff ID not provided.");
}

$id = intval($_GET['id']); // secure integer conversion

// Delete staff
$sql = "DELETE FROM staff WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>
            alert('✅ Staff deleted successfully!');
            window.location='staff_manage_details.php';
          </script>";
} else {
    echo "<script>
            alert('❌ Error deleting staff!');
            window.location='staff_manage_details.php';
          </script>";
}
?>
