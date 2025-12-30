<?php
include 'db.php';

$students  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM student"))['total'];
$teachers  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM teachers"))['total'];
$courses   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM course"))['total'];
$enrolls   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM enrollment"))['total'];
$course_teacher = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) total FROM course_teacher"))['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1d0118ff;
        }
        .container {
            width: 80%;
            margin: auto;
        }
        h1 {
            text-align: center;
            color: #f3ededff;
        }
        .box {
            background: white;
            padding: 20px;
            margin: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 0 5px #220606ff;
        }
        .box a {
            text-decoration: none;
            color: #0066cc;
            font-weight: bold;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Student Enrollment Dashboard</h1>

    <div class="grid">
        <div class="box">
            <h3>Students</h3>
            <p>Total: <?= $students ?></p>
            <a href="student_display.php">View Students</a>
        </div>

        <div class="box">
            <h3>Teachers</h3>
            <p>Total: <?= $teachers ?></p>
            <a href="teacher_display.php">View Teachers</a>
        </div>

        <div class="box">
            <h3>Courses</h3>
            <p>Total: <?= $courses ?></p>
            <a href="course_display.php">View Courses</a>
        </div>

        <div class="box">
            <h3>Enrollments</h3>
            <p>Total: <?= $enrolls ?></p>
            <a href="enrollment_display.php">View Enrollments</a>
        </div>

        <div class="box">
            <h3>Course Teachers</h3>
            <p>Total: <?= $course_teacher ?></p>
            <a href="course_teacher_display.php">View</a>
        </div>

        <div class="box">
            <h3>Reports</h3>
            <p>Summary</p>
            <a href="report.php">View Reports</a>
        </div>
    </div>
</div>

</body>
</html>  