<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Enrollment List</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-primary">ENROLLMENT DETAILS</h2>
        <a href="enrollment_add.php" class="btn btn-success">Add Enrollment</a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>Enrollment No</th>
                            <th>Student Name</th>
                            <th>Course Name</th>
                            <th>Status</th>
                            <th>Enrollment Date</th>
                            <th>Operations</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        include 'db.php';

                        $sql = "SELECT 
                                    enrollment.enrollment_id,
                                    student.first_name,
                                    student.last_name,
                                    course.course_name,
                                    enrollment.status,
                                    enrollment.enrollment_date
                                FROM enrollment
                                LEFT JOIN student 
                                    ON enrollment.student_id = student.id
                                LEFT JOIN course 
                                    ON enrollment.course_id = course.course_id";

                        $result = mysqli_query($conn, $sql);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {

                                $id = $row['enrollment_id'];
                                $student_name = $row['first_name'] . ' ' . $row['last_name'];
                                $course_name = $row['course_name'];
                                $status = $row['status'];
                                $date = $row['enrollment_date'];

                                echo "
                                <tr>
                                    <td>$id</td>
                                    <td>$student_name</td>
                                    <td>$course_name</td>
                                    <td>
                                        <span class='badge bg-info'>$status</span>
                                    </td>
                                    <td>$date</td>
                                    <td>
                                        <a href='enrollment_update.php?updateid=$id' 
                                           class='btn btn-sm btn-warning me-1'>
                                           Update
                                        </a>
                                        <a href='enrollment_delete.php?deleteid=$id' 
                                           class='btn btn-sm btn-danger'
                                           onclick=\"return confirm('Are you sure?')\">
                                           Delete
                                        </a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "
                            <tr>
                                <td colspan='6' class='text-danger'>No Enrollment Records Found</td>
                            </tr>";
                        }
                        ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
