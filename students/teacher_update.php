<?php
require 'db.php';

$updateid = $_GET['updateid'];
$sql = "SELECT * FROM teachers WHERE id=$updateid";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (isset($_POST['Update'])) {
    $teacher_name = $_POST['teacher_name'];
    $subject      = $_POST['subject'];
    $email        = $_POST['email'];
    $phone        = $_POST['phone'];
    $hire_date    = $_POST['hire_date'];

    $update_sql = "UPDATE teachers SET 
                   teacher_name='$teacher_name', 
                   subject='$subject', 
                   email='$email',
                   phone='$phone',
                   hire_date='$hire_date'
                   WHERE id=$updateid";

    $update_result = mysqli_query($conn, $update_sql);

    if ($update_result) {
        header('Location: teacher_display.php');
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
    <title>Update Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center fs-4">
                    UPDATE TEACHER
                </div>

                <div class="card-body">
                    <form method="post">

                        <div class="mb-3">
                            <label class="form-label">Teacher Name</label>
                            <input type="text" class="form-control" name="teacher_name" value="<?php echo $row['teacher_name']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <input type="text" class="form-control" name="subject" value="<?php echo $row['subject']; ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" value="<?php echo $row['email']; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone" value="<?php echo $row['phone']; ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Hire Date</label>
                            <input type="date" class="form-control" name="hire_date" value="<?php echo $row['hire_date']; ?>">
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
