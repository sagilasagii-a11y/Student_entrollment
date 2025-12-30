<?php
include 'db.php';

$deleteid = $_GET['deleteid'];

// Delete the record from course table
$sql = "DELETE FROM course WHERE course_id = $deleteid";
$result = mysqli_query($conn, $sql);

if ($result) {
    // Redirect to the course display page
    header('Location: course_display.php');
    exit(); // Always exit after redirect
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>
