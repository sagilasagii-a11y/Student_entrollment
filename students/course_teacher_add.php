<?php
require 'db.php';

// Fetch courses and teachers
$course_result  = mysqli_query($conn, "SELECT course_id, course_name FROM course");
$teacher_result = mysqli_query($conn, "SELECT id, teacher_name FROM teachers");

if (isset($_POST['submit'])) {
    $course_id  = (int)$_POST['course_id'];
    $teacher_id = (int)$_POST['teacher_id'];

    $sql = "INSERT INTO course_teacher (course_id, teacher_id)
            VALUES ($course_id, $teacher_id)";

    if (mysqli_query($conn, $sql)) {
        header('Location: course_teacher_display.php');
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
    <title>Assign Teacher to Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">

                <div class="card-header bg-primary text-white text-center fs-4">
                    ASSIGN TEACHER TO COURSE
                </div>

                <div class="card-body">
                    <form method="post">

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

                        <!-- Teacher -->
                        <div class="mb-3">
                            <label class="form-label">Select Teacher</label>
                            <select class="form-control" name="teacher_id" required>
                                <option value="">-- Select Teacher --</option>
                                <?php
                                while ($teacher = mysqli_fetch_assoc($teacher_result)) {
                                    echo "<option value='{$teacher['id']}'>
                                            {$teacher['teacher_name']}
                                          </option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="submit" class="btn btn-primary">
                                Assign
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>
