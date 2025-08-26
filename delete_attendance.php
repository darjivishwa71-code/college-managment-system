<?php
include 'db.php';

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Secure integer conversion

    // Delete query
    $query = "DELETE FROM attendance WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        // Success → back to attendance page
        header("Location: teacher_attendance_insert.php?msg=deleted");
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request!";
}
?>
