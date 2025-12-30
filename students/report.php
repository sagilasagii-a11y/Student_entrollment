<?php
include 'db.php';
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Student Course Teacher Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">

    <h2 class="text-primary mb-4 text-center">STUDENT- COURSE - TEACHER REPORT</h2>

    <div class="card shadow">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>Course Name</th>
                            <th>Teacher Name</th>
                            <th>Student Name</th>
                            <th>Status</th>
                            <th>Enrollment Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "
                        SELECT 
                            c.course_name,
                            t.teacher_name,
                            CONCAT(s.first_name, ' ', s.last_name) AS student_name,
                            e.status,
                            e.enrollment_date
                        FROM enrollment e
                        JOIN student s 
                            ON e.student_id = s.id
                        JOIN course c 
                            ON e.course_id = c.course_id
                        LEFT JOIN course_teacher ct
                            ON c.course_id = ct.course_id
                        LEFT JOIN teachers t
                            ON ct.teacher_id = t.id
                        ORDER BY c.course_name, t.teacher_name, s.first_name, s.last_name
                        ";

                        $result = mysqli_query($conn, $sql);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $course  = $row['course_name'];
                                $teacher = $row['teacher_name'] ?? 'Not Assigned';
                                $student = $row['student_name'];
                                $status  = $row['status'];
                                $date    = $row['enrollment_date'];

                                echo "
                                <tr>
                                    <td>$course</td>
                                    <td>$teacher</td>
                                    <td>$student</td>
                                    <td>$status</td>
                                    <td>$date</td>
                                </tr>";
                            }
                        } else {
                            echo "
                            <tr>
                                <td colspan='5' class='text-danger text-center'>
                                    No Records Found
                                </td>
                            </tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
