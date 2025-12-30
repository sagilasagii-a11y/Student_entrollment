<?php
include 'db.php';

$deleteid = $_GET['deleteid'];

// Delete the record
$sql = "DELETE FROM student WHERE id=$deleteid";
$result = mysqli_query($conn, $sql);

if ($result) {
    // Redirect to display page
    header('Location: student_display.php'); // make sure this path is correct
    exit(); // always exit after redirect
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>
