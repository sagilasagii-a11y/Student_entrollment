<?php
include 'db.php';

if (!isset($_GET['deleteid'])) {
    header('Location: enrollment_display.php');
    exit();
}

$deleteid = (int)$_GET['deleteid'];

$sql = "DELETE FROM enrollment WHERE enrollment_id = $deleteid";

if (mysqli_query($conn, $sql)) {
    header('Location: enrollment_display.php');
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>
