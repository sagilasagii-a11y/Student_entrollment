<?php
require 'db.php';

$updateid = (int)$_GET['updateid'];

/* Fetch enrollment record */
$sql = "SELECT * FROM enrollment WHERE enrollment_id = $updateid";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

/* Fetch students and courses */
$students_result = mysqli_query($conn, "SELECT id, first_name, last_name FROM student");
$courses_result  = mysqli_query($conn, "SELECT course_id, course_name FROM course");

if (isset($_POST['update'])) {

    $student_id = $_POST['student_id'];
    $course_id  = $_POST['course_id'];
    $status     = $_POST['status'];

    $update_sql = "UPDATE enrollment SET
                    student_id = '$student_id',
                    course_id  = '$course_id',
                    status     = '$status'
                   WHERE enrollment_id = $updateid";

    if (mysqli_query($conn, $update_sql)) {
        header('Location: enrollment_display.php');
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Update Enrollment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-6">

<div class="card shadow">
<div class="card-header bg-primary text-white text-center fs-4">
    UPDATE ENROLLMENT
</div>

<div class="card-body">
<form method="post">

<!-- Student -->
<div class="mb-3">
<label class="form-label">Select Student</label>
<select class="form-control" name="student_id" required>
<option value="">-- Select Student --</option>
<?php
while ($student = mysqli_fetch_assoc($students_result)) {
    $selected = ($student['id'] == $row['student_id']) ? 'selected' : '';
    echo "<option value='{$student['id']}' $selected>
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
while ($course = mysqli_fetch_assoc($courses_result)) {
    $selected = ($course['course_id'] == $row['course_id']) ? 'selected' : '';
    echo "<option value='{$course['course_id']}' $selected>
            {$course['course_name']}
          </option>";
}
?>
</select>
</div>

<!-- STATUS -->
<div class="mb-3">
<label class="form-label">Status</label>
<select name="status" class="form-control" required>
    <option value="Pending"  <?= ($row['status']=="Pending")?'selected':'' ?>>Pending</option>
    <option value="Approved" <?= ($row['status']=="Approved")?'selected':'' ?>>Approved</option>
    <option value="Rejected" <?= ($row['status']=="Rejected")?'selected':'' ?>>Rejected</option>
</select>
</div>

<div class="d-grid">
<button type="submit" name="update" class="btn btn-primary">
    Update Enrollment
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
