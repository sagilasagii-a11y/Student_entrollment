<?php
require 'db.php';

// Fetch students and courses for dropdowns
$student_result = mysqli_query($conn, "SELECT id, first_name, last_name FROM student");
$course_result  = mysqli_query($conn, "SELECT course_id, course_name FROM course");

if (isset($_POST['submit'])) {
    $student_id = (int)$_POST['student_id'];
    $course_id  = (int)$_POST['course_id'];
    $status     = $_POST['status'];   // 👈 FORM VALUE
    $enrollment_date = date('Y-m-d');

    $sql = "INSERT INTO enrollment 
            (student_id, course_id, status, enrollment_date)
            VALUES ($student_id, $course_id, '$status', '$enrollment_date')";

    if (mysqli_query($conn, $sql)) {
        header('Location: enrollment_display.php');
        exit();
    } else {
        die("Error: " . mysqli_error($conn));
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Add Enrollment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">

                <div class="card-header bg-primary text-white text-center fs-4">
                    ADD ENROLLMENT
                </div>

                <div class="card-body">
                    <form method="post">

                        <!-- Student -->
                        <div class="mb-3">
                            <label class="form-label">Select Student</label>
                            <select class="form-control" name="student_id" required>
                                <option value="">-- Select Student --</option>
                                <?php
                                while ($student = mysqli_fetch_assoc($student_result)) {
                                    echo "<option value='{$student['id']}'>
                                            {$student['first_name']} {$student['last_name']}
                                          </option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Course -->
                        <div class="mb-3">
                            <label class="form-label">Select Course</label>
                            <select class="form-control" name="course_id" required>
                                <option value="">-- Select Course --</option>
                                <?php
                                while ($course = mysqli_fetch_assoc($course_result)) {
                                    echo "<option value='{$course['course_id']}'>
                                            {$course['course_name']}
                                          </option>";
                                }
                                ?>
                            </select>
                        </div>

                        <!-- ✅ STATUS -->
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-control" name="status" required>
                                <option value="Pending" selected>Pending</option>
                                <option value="Approved">Approved</option>
                                <option value="Rejected">Rejected</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="submit" class="btn btn-primary">
                                Enroll
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
