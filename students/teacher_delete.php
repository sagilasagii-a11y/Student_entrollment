<?php
include 'db.php';

$deleteid = $_GET['deleteid'];

// Delete the record from teachers table
$sql = "DELETE FROM teachers WHERE id=$deleteid";
$result = mysqli_query($conn, $sql);

if ($result) {
    // Redirect to the teacher display page
    header('Location: teacher_display.php');
    exit(); // always exit after redirect
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>
