<?php
include 'db.php';

if (!isset($_GET['deleteid'])) {
    header('Location: course_teacher_display.php');
    exit();
}

$deleteid = (int)$_GET['deleteid'];

$sql = "DELETE FROM course_teacher WHERE id = $deleteid";

if (mysqli_query($conn, $sql)) {
    header('Location: course_teacher_display.php');
    exit();
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
?>
