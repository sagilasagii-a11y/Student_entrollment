<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Course Teacher List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-primary">COURSE – TEACHER DETAILS</h2>
        <a href="course_teacher_add.php" class="btn btn-success">
            Assign Teacher
        </a>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center align-middle">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>Course Name</th>
                            <th>Teacher Name</th>
                            <th>Operations</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        include 'db.php';

                        $sql = "SELECT 
                                    ct.id,
                                    c.course_name,
                                    t.teacher_name
                                FROM course_teacher ct
                                INNER JOIN course c 
                                    ON ct.course_id = c.course_id
                                INNER JOIN teachers t 
                                    ON ct.teacher_id = t.id";

                        $result = mysqli_query($conn, $sql);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {

                                $id      = $row['id'];
                                $course  = $row['course_name'];
                                $teacher = $row['teacher_name'];

                                echo "
                                <tr>
                                    <td>$id</td>
                                    <td>$course</td>
                                    <td>$teacher</td>
                                    <td>
                                        <a href='course_teacher_update.php?updateid=$id'
                                           class='btn btn-sm btn-warning me-1'>
                                           Update
                                        </a>

                                        <a href='course_teacher_delete.php?deleteid=$id'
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
                                <td colspan='4' class='text-danger text-center'>
                                    No Course–Teacher Records Found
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
