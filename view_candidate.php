<?php 
// Include database connection
include 'db_connection.php';

// Query to fetch all distinct departments, positions, and statuses for dropdown filters
$departments_query = "SELECT DISTINCT field_of_study FROM student_tbl ORDER BY field_of_study";
$positions_query = "SELECT DISTINCT position_name FROM candidate_tbl ORDER BY position_name";

$departments_result = mysqli_query($conn, $departments_query);
$positions_result = mysqli_query($conn, $positions_query);

// Query to fetch all candidates along with their details from student_tbl
$sql = "
    SELECT 
        candidate_tbl.candidate_id,
        candidate_tbl.student_id,
        candidate_tbl.position_name,
        student_tbl.firstname,
        student_tbl.lastname,
        student_tbl.gender,
        student_tbl.dob,
        student_tbl.field_of_study,
        student_tbl.year_of_study,
        student_tbl.cgpa,
        student_tbl.image,
        candidate_tbl.request_date,
        
        candidate_tbl.status
    FROM 
        candidate_tbl
    JOIN 
        student_tbl 
    ON 
        candidate_tbl.student_id = student_tbl.student_id
";

$result = mysqli_query($conn, $sql);

// Export to Excel functionality
if (isset($_GET['export'])) {
    header("Content-Type: application/xls");
    header("Content-Disposition: attachment; filename=candidates_list.xls");
    header("Pragma: no-cache");
    header("Expires: 0");
    
    // Output Excel headers
    echo "Candidate ID\tStudent ID\tFirstname\tLastname\tGender\tDOB\tField of Study\tYear of Study\tPosition\tSupply\tCGPA\tStatus\n";

    // Output rows
    while ($row = mysqli_fetch_assoc($result)) {
        echo $row['candidate_id'] . "\t" . $row['student_id'] . "\t" . $row['firstname'] . "\t" . $row['lastname'] . "\t" . 
             $row['gender'] . "\t" . $row['dob'] . "\t" . $row['field_of_study'] . "\t" . $row['year_of_study'] . "\t" . 
             $row['position_name'] . "\t" . $row['supply'] . "\t" . $row['cgpa'] . "\t" . $row['status'] . "\n";
    }

    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Candidates | Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.dataTables.min.css">

    <style>
        body {
            background: url('your_background_image.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
        }

        .sidebar {
            height: 100vh;
            background-color: #343a40;
            padding:0px;
            position: fixed;
            top: 0;
            left: 0;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 9px;
            font-size: 18px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .dashboard-content {
            margin-left: 240px;
            padding: 20px;
        }

        .dashboard-header {
            background-color: #3388FF;
            padding: 20px;
            color: white;
            text-align: center;
            font-size: 24px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
            position: relative;
        }

        .logout-btn {
            position: absolute;
            right: 20px;
            top: 20px;
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }

        .logout-btn:hover {
            background-color: #c82333;
        }

        .table-container {
            margin-top: 20px;
        }

        .img-thumbnail {
            width: 60px;
            height: 60px;
            transition: transform 0.3s ease-in-out;
        }

        .img-thumbnail:hover {
            transform: scale(2.5);
        }

        .filter-container {
            margin-top: 20px;
            margin-bottom: 15px;
            display: flex;
            gap: 15px;
            align-items: center;
            justify-content: center;
        }

        .action-buttons {
            margin-top: 20px;
            text-align: center;
        }

        .action-buttons button {
            margin-right: 10px;
        }

        .rejected-row {
            background-color: #ffcccc !important;
        }
        .withdrawal-row {
    background-color: #e6f7ff !important; /* Light blue color */
}

        
    </style>
</head>
<body>

<div class="sidebar">
    <a href="dashboard_admin.php"><i class="fas fa-home"></i> HOME</a>
    <a href="view_candidate.php" class="active"><i class="fas fa-users"></i> VIEW CANDIDATES</a>
    <a href="view_students.php"><i class="fas fa-user-graduate"></i> STUDENTS</a>
    <a href="election_report.php"><i class="fas fa-chart-bar"></i> ELECTION REPORT</a>
    <a href="pending_candidates.php"><i class="fas fa-user-clock"></i> PENDING REQUEST</a>
    <a href="view_login_counts.php"><i class="fas fa-address-book"></i> USER LOGIN TIME</a>
    <a href="set_dates.php"><i class="fas fa-hourglass-half"></i> DATE</a>
</div>

<div class="dashboard-content">
    <div class="dashboard-header">
        CANDIDATE LIST
        <button class="logout-btn" onclick="window.location.href='login.php'">Logout</button>
    </div>

    <!-- Dropdown Filters -->
    <div class="filter-container">
        <div class="form-group">
            <label for="filterDepartment">Filter by Department:</label>
            <select id="filterDepartment" class="form-control">
                <option value="">All Departments</option>
                <?php while ($row = mysqli_fetch_assoc($departments_result)) : ?>
                    <option value="<?= htmlspecialchars($row['field_of_study']) ?>"><?= htmlspecialchars($row['field_of_study']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="filterPosition">Filter by Position:</label>
            <select id="filterPosition" class="form-control">
                <option value="">All Positions</option>
                <?php while ($row = mysqli_fetch_assoc($positions_result)) : ?>
                    <option value="<?= htmlspecialchars($row['position_name']) ?>"><?= htmlspecialchars($row['position_name']) ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="filterStatus">Filter by Status:</label>
            <select id="filterStatus" class="form-control">
                <option value="">All Status</option>
                <option value="accepted">Accepted</option>
                <option value="rejected">Rejected</option>
                <option value="withdrawal">Withdrawal</option>
            </select>
        </div>
    </div>

    <!-- Candidates Table -->
    <div class="table-container">
        <table id="candidatesTable" class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>Image</th>
                    <th>Candidate ID</th>
                    <th>Student ID</th>
                    <th>Firstname</th>
                    <th>Lastname</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Batch</th>
                    
                    <th>Request Date</th>
                    <th>CGPA</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            <?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $imageSrc = !empty($row['image']) ? 'data:image/jpeg;base64,' . base64_encode($row['image']) : 'default_image.jpg';
        $rowClass = '';

        if ($row['status'] === 'rejected') {
            $rowClass = 'rejected-row';
        } elseif ($row['status'] === 'withdrawal') {
            $rowClass = 'withdrawal-row';
        }

        echo "<tr class='" . $rowClass . "'>";
        echo "<td><img src='" . $imageSrc . "' alt='Candidate Image' class='img-thumbnail'></td>";
        echo "<td>" . htmlspecialchars($row['candidate_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['student_id']) . "</td>";
        echo "<td>" . htmlspecialchars($row['firstname']) . "</td>";
        echo "<td>" . htmlspecialchars($row['lastname']) . "</td>";
        echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
        echo "<td>" . htmlspecialchars($row['dob']) . "</td>";
        echo "<td>" . htmlspecialchars($row['field_of_study']) . "</td>";
        echo "<td>" . htmlspecialchars($row['position_name']) . "</td>";
        echo "<td>" . htmlspecialchars($row['year_of_study']) . "</td>";
        echo "<td>" . htmlspecialchars($row['request_date']) . "</td>";
        echo "<td>" . htmlspecialchars($row['cgpa']) . "</td>";
        echo "<td>" . htmlspecialchars($row['status']) . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='13'>No candidates found.</td></tr>";
}
?>

            </tbody>
        </table>
    </div>

    <!-- Buttons for Export and Print -->
    <div class="action-buttons">
        <a href="view_candidate.php?export=1" class="btn btn-success">Export to Excel</a>
        <button onclick="window.print()" class="btn btn-secondary">Print</button>
    </div>
</div>

<!-- Required Scripts -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.html5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.print.min.js"></script>
<script>
    $(document).ready(function () {
        const table = $('#candidatesTable').DataTable({
            paging: true,
            searching: true,
            responsive: true
        });

        $('#filterDepartment, #filterPosition, #filterStatus').on('change', function () {
            const department = $('#filterDepartment').val();
            const position = $('#filterPosition').val();
            const status = $('#filterStatus').val();

            table.column(7).search(department);
            table.column(8).search(position);
            table.column(12).search(status).draw();
        });
    });
</script>
</body>
</html>
