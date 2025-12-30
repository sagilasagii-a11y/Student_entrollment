<?php
require 'db.php';

$updateid = (int)$_GET['updateid'];

/* Fetch course_teacher record */
$sql = "SELECT * FROM course_teacher WHERE id = $updateid";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

/* Fetch courses and teachers */
$courses_result  = mysqli_query($conn, "SELECT course_id, course_name FROM course");
$teachers_result = mysqli_query($conn, "SELECT id, teacher_name FROM teachers");

if (isset($_POST['update'])) {

    $course_id  = $_POST['course_id'];
    $teacher_id = $_POST['teacher_id'];

    $update_sql = "UPDATE course_teacher SET
                    course_id = '$course_id',
                    teacher_id = '$teacher_id'
                   WHERE id = $updateid";

    if (mysqli_query($conn, $update_sql)) {
        header('Location: course_teacher_display.php');
        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Update Course Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow">
<div class="card-header bg-warning text-center fs-4">
    UPDATE COURSE – TEACHER
</div>

<div class="card-body">
<form method="post">

<!-- Course -->
<div class="mb-3">
<label class="form-label">Select Course</label>
<select class="form-control" name="course_id" required>
<option value="">-- Select Course --</option>
<?php
while ($course = mysqli_fetch_assoc($courses_result)) {
    $selected = ($course['course_id'] == $row['course_id']) ? 'selected' : '';
    echo "<option value='{$course['course_id']}' $selected>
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
while ($teacher = mysqli_fetch_assoc($teachers_result)) {
    $selected = ($teacher['id'] == $row['teacher_id']) ? 'selected' : '';
    echo "<option value='{$teacher['id']}' $selected>
            {$teacher['teacher_name']}
          </option>";
}
?>
</select>
</div>

<div class="d-grid">
<button type="submit" name="update" class="btn btn-warning">
    Update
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
