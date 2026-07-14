<?php
session_start();
include('db_connection.php');

// Set default account status for new students
$updateDefaultSql = "UPDATE student_tbl SET account = 'deactivated' WHERE account IS NULL";
mysqli_query($conn, $updateDefaultSql);

// Update student voting status in student_tbl
$updateStatusSql = "
    UPDATE student_tbl s
    LEFT JOIN votes_tbl v ON s.student_id = v.student_id
    SET s.status = IF(v.student_id IS NOT NULL, 'voted', 'unvoted')
";
mysqli_query($conn, $updateStatusSql);

// Get filter parameters
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$department = isset($_GET['department']) ? $_GET['department'] : 'all';

$whereClause = '';
if ($filter == 'voted') {
    $whereClause = "WHERE s.status = 'voted'";
} elseif ($filter == 'unvoted') {
    $whereClause = "WHERE s.status = 'unvoted'";
}

// Add department filter
if ($department != 'all') {
    $whereClause .= $whereClause ? " AND " : "WHERE ";
    $whereClause .= "s.field_of_study = '" . mysqli_real_escape_string($conn, $department) . "'";
}

// Get distinct departments for the dropdown
$departmentsQuery = "SELECT DISTINCT field_of_study FROM student_tbl";
$departmentsResult = mysqli_query($conn, $departmentsQuery);

// Get filtered student data
$sql = "
    SELECT s.student_id, CONCAT(s.firstname, ' ', s.lastname) AS studentName, s.gender, s.dob, s.year_of_study, 
           s.field_of_study, s.supply, s.account, s.status, s.cgpa, s.image
    FROM student_tbl s
    $whereClause
";
$result = mysqli_query($conn, $sql);


// Toggle account status
if (isset($_GET['toggle_account'])) {
    $student_id = $_GET['student_id'];
    $current_status = $_GET['status'];
    $new_status = $current_status === 'active' ? 'deactivated' : 'active';
    
    $toggle_sql = "UPDATE student_tbl SET account = '$new_status' WHERE student_id = '$student_id'";
    mysqli_query($conn, $toggle_sql);
    
    header("Location: view_students.php");
    exit;
}

// Export to Excel
if (isset($_GET['export'])) {
    header("Content-Type: application/xls");
    header("Content-Disposition: attachment; filename=student_voter_list.xls");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    echo "Student ID\tName\tGender\tDOB\tBatch\tDepartment\tSupply\tStatus\tCGPA\tAccount Status\n";
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row["student_id"] . "\t" . $row["studentName"] . "\t" . $row["gender"] . "\t" . $row["dob"] . "\t" . 
             $row["year_of_study"] . "\t" . $row["field_of_study"] . "\t" . $row["supply"] . "\t" . $row["status"] . "\t" . 
             $row["cgpa"] . "\t" . ucfirst($row["account"]) . "\n";
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students List</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <style>
        body {
            background: url('your_background_image.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
        }
        .sidebar { height: 200vh; background-color: #343a40; padding: 15px; }
        .sidebar a { color: white; display: block; padding: 15px;  font-size: 18px; text-decoration: none; }
        .sidebar a:hover { background-color: #495057; }
        .dashboard-content { padding: 20px; }
        .dashboard-header { background-color: #3388FF; padding: 20px; color: white; font-size: 24px; font-weight: bold; border-radius: 5px; position: relative; }
        .logout-btn { position: absolute; top: 20px; right: 20px; background-color: #dc3545; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        .btn-toggle { padding: 10px 20px; border-radius: 5px; cursor: pointer; transition: background-color 0.3s ease; }
        .btn-toggle.active { background-color: #ffc107; }
        .btn-toggle.deactivated { background-color: #dc3545; }
        .voted-row { background-color: #d4edda !important; } /* Light green color for voted rows */
        .img-thumbnail {
            width: 60px;
            height: 60px;
            transition: transform 0.3s ease-in-out;
        }
        .img-thumbnail:hover {
            transform: scale(2.5);
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-3 col-lg-2 sidebar">
                <a href="dashboard_admin.php"><i class="fas fa-home"></i> HOME</a>
                <a href="view_candidate.php"><i class="fas fa-list"></i> VIEW CANDIDATES</a>
                <a href="view_students.php"><i class="fas fa-users"></i> STUDENTS</a>
                <a href="election_report.php"><i class="fas fa-chart-bar"></i> ELECTION REPORT</a>
                <a href="pending_candidates.php"><i class="fas fa-user-clock"></i> PENDING REQUEST</a>
                <a href="view_login_counts.php"><i class="fas fa-address-book"></i> USER LOGIN TIME</a>
                <a href="set_dates.php"><i class="fas fa-hourglass-half"></i> DATE</a>
            </nav>

            <div class="col-md-9 col-lg-10 dashboard-content">
                <div class="dashboard-header">
                    REGISTERED STUDENTS
                    <a href="login.php" class="btn btn-danger logout-btn">Logout</a>
                </div>

                <div class="mt-4">
                    <div class="mb-3">
                        <a href="add_student.php" class="btn btn-primary">Add Student</a>
                    </div>
                    
                    <!-- Filter Form -->
                    <form method="GET" action="view_students.php" class="form-inline mb-3">
                        <label for="filter" class="mr-2">Filter:</label>
                        <select name="filter" id="filter" class="form-control mr-2" onchange="this.form.submit()">
                            <option value="all" <?= $filter == 'all' ? 'selected' : '' ?>>All Voters</option>
                            <option value="voted" <?= $filter == 'voted' ? 'selected' : '' ?>>Voted Students</option>
                            <option value="unvoted" <?= $filter == 'unvoted' ? 'selected' : '' ?>>Unvoted Students</option>
                        </select>

                          <label for="department" class="ml-3 mr-2">Filter by Department:</label>
                        <select name="department" id="department" class="form-control mr-2" onchange="this.form.submit()">
                            <option value="all" <?= $department == 'all' ? 'selected' : '' ?>>All Departments</option>
                            <?php while ($dept = mysqli_fetch_assoc($departmentsResult)): ?>
                                <option value="<?= htmlspecialchars($dept['field_of_study']) ?>" <?= $department == $dept['field_of_study'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($dept['field_of_study']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>

                        <a href="view_students.php?export=1" class="btn btn-success ml-2">Export to Excel</a>
                        <button onclick="window.print()" class="btn btn-primary" style="margin-left: 10px;">
                            <i class="fas fa-print"></i> Print
                        </button>
                    </form>

                    <!-- Students Table -->
                    <table id="studentsTable" class="table table-hover table-bordered">
                        <thead class="thead-dark">
                            <tr>
                                <th>Image</th>
                                <th>STUDENT ID</th>
                                <th>NAME</th>
                                <th>GENDER</th>
                                <th>DATE OF BIRTH</th>
                                <th>BATCH</th>
                                <th>DEPARTMENT</th>
                                <th>SUPPLY</th>
                                <th>STATUS</th>
                                <th>CGPA</th>
                                <th>ACCOUNT STATUS</th>
                                <th>EDIT</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            if (mysqli_num_rows($result) > 0) {
                                mysqli_data_seek($result, 0);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $rowClass = $row["status"] === 'voted' ? 'voted-row' : '';
                                    $accountStatusClass = $row["account"] === 'active' ? 'active' : 'deactivated';

                                    $imageSrc = !empty($row['image']) ? 'data:image/jpeg;base64,' . base64_encode($row['image']) : 'path_to_default_image.jpg';

                                    echo "<tr class='$rowClass'>";
                                    echo "<td><img src='" . $imageSrc . "' alt='Student Image' class='img-thumbnail'></td>";
                                    echo "<td>" . $row["student_id"] . "</td>";
                                    echo "<td>" . $row["studentName"] . "</td>";
                                    echo "<td>" . $row["gender"] . "</td>";
                                    echo "<td>" . $row["dob"] . "</td>";
                                    echo "<td>" . $row["year_of_study"] . "</td>";
                                    echo "<td>" . $row["field_of_study"] . "</td>";
                                    echo "<td>" . $row["supply"] . "</td>";
                                    echo "<td>" . $row["status"] . "</td>";
                                    echo "<td>" . $row["cgpa"] . "</td>";
                                    echo "<td>
                                        <a href='view_students.php?toggle_account=1&student_id=" . $row['student_id'] . "&status=" . $row['account'] . "' class='btn btn-toggle $accountStatusClass'>" . ucfirst($row["account"]) . "</a>
                                    </td>";
                                    echo "<td><a href='update_student.php?student_id=" . $row['student_id'] . "' class='btn btn-warning'>Edit</a></td>";
                                    echo "</tr>";
                                }
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#studentsTable').DataTable();
        });
    </script>
</body>
</html>
