<?php
require 'db.php';

$updateid = $_GET['updateid'];

// Fetch course data
$sql = "SELECT * FROM course WHERE course_id = $updateid";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['Update'])) {
    $course_name = $_POST['course_name'];
    $description = $_POST['description'];
    $start_date  = $_POST['start_date'];
    $end_date    = $_POST['end_date'];

    $update_sql = "UPDATE course SET 
                   course_name='$course_name',
                   description='$description',
                   start_date='$start_date',
                   end_date='$end_date'
                   WHERE course_id=$updateid";

    $update_result = mysqli_query($conn, $update_sql);

    if ($update_result) {
        header('Location: course_display.php');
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
    <title>Update Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center fs-4">
                    UPDATE COURSE
                </div>

                <div class="card-body">
                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label">Course Name</label>
                            <input type="text" class="form-control" name="course_name" value="<?php echo $row['course_name']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"><?php echo $row['description']; ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Start Date</label>
                            <input type="date" class="form-control" name="start_date" value="<?php echo $row['start_date']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">End Date</label>
                            <input type="date" class="form-control" name="end_date" value="<?php echo $row['end_date']; ?>" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="Update" class="btn btn-primary">Update</button>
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
