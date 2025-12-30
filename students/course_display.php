<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Course List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<div class="container my-5">

    <div class="card shadow">

        <!-- Header -->
        <div class="card-header bg-primary text-white fs-4 d-flex justify-content-between align-items-center">
            <span>COURSE DETAILS</span>
            <!-- Add Course Button -->
            <a href="course_add.php" class="btn btn-light btn-sm fw-bold">
                + Add Course
            </a>
        </div>

        <!-- Body -->
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>c.No</th>
                            <th>Course Name</th>
                            <th>Description</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Operations</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        include 'db.php';

                        $sql = "SELECT * FROM course";
                        $result = mysqli_query($conn, $sql);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id          = $row['course_id'];
                                $name        = $row['course_name'];
                                $description = $row['description'];
                                $start_date  = $row['start_date'];
                                $end_date    = $row['end_date'];

                                echo '
                                <tr>
                                    <td>'.$id.'</td>
                                    <td>'.$name.'</td>
                                    <td>'.$description.'</td>
                                    <td>'.$start_date.'</td>
                                    <td>'.$end_date.'</td>
                                    <td>
                                        <a href="course_update.php?updateid='.$id.'" 
                                           class="btn btn-sm btn-warning me-1">
                                           Update
                                        </a>
                                        <a href="course_delete.php?deleteid='.$id.'" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm(\'Are you sure?\')">
                                           Delete
                                        </a>
                                    </td>
                                </tr>';
                            }
                        } else {
                            echo '<tr><td colspan="6">No Records Found</td></tr>';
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
