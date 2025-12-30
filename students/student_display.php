<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student List</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container my-5">

    <div class="card shadow">

        <!-- Header -->
        <div class="card-header bg-primary text-white fs-4 d-flex justify-content-between align-items-center">
            <span>STUDENT DETAILS</span>
            <!-- Add Student Button -->
            <a href="student_add.php" class="btn btn-light btn-sm fw-bold">
                + Add Student
            </a>
        </div>

        <!-- Body -->
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>S.No</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Operations</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        include 'db.php';

                        $sql = "SELECT * FROM student";
                        $result = mysqli_query($conn, $sql);

                        if ($result) {
                            while ($row = mysqli_fetch_assoc($result)) {
                                $id        = $row['id'];
                                $firstname = $row['first_name'];
                                $lastname  = $row['last_name'];
                                $email     = $row['email'];
                                $phone     = $row['phone'];
                                $address   = $row['address'];

                                echo '
                                <tr>
                                    <td>'.$id.'</td>
                                    <td>'.$firstname.'</td>
                                    <td>'.$lastname.'</td>
                                    <td>'.$email.'</td>
                                    <td>'.$phone.'</td>
                                    <td>'.$address.'</td>
                                    <td>
                                        <a href="student_update.php?updateid='.$id.'" 
                                           class="btn btn-sm btn-warning me-1">
                                           Update
                                        </a>
                                        <a href="student_delete.php?deleteid='.$id.'" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm(\'Are you sure?\')">
                                           Delete
                                        </a>
                                    </td>
                                </tr>';
                            }
                        } else {
                            echo '<tr><td colspan="7">No Records Found</td></tr>';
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
