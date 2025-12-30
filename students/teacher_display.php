<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Teacher List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-primary">TEACHER DETAILS</h2>
        <a href="teacher_add.php" class="btn btn-success">Add Teacher</a>
    </div>

    <div class="card shadow">

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>T.No</th>
                            <th>Teacher Name</th>
                            <th>Subject</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Hire Date</th>
                            <th>Operations</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        include 'db.php';

                        $sql = "SELECT * FROM teachers";
                        $result = mysqli_query($conn, $sql);

                        if ($result) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id           = $row['id'];
                                $teacher_name = $row['teacher_name'];
                                $subject      = $row['subject'];
                                $email        = $row['email'];
                                $phone        = $row['phone'];
                                $hire_date    = $row['hire_date'];

                                echo '
                                <tr>
                                    <td>'.$id.'</td>
                                    <td>'.$teacher_name.'</td>
                                    <td>'.$subject.'</td>
                                    <td>'.$email.'</td>
                                    <td>'.$phone.'</td>
                                    <td>'.$hire_date.'</td>
                                    <td>
                                        <a href="teacher_update.php?updateid='.$id.'" 
                                           class="btn btn-sm btn-warning me-1">
                                           Update
                                        </a>
                                        <a href="teacher_delete.php?deleteid='.$id.'" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm(\'Are you sure?\')">
                                           Delete
                                        </a>
                                    </td>
                                </tr>';
                            }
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
