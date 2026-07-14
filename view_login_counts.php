<?php
include 'db_connection.php';

// Fetch student login counts and the latest login time
$sql = "
    SELECT s.student_id, s.firstname, s.lastname, s.field_of_study, 
           COUNT(l.log_id) AS login_count, MAX(l.login_time) AS latest_login_time
    FROM student_tbl s
    LEFT JOIN login_log_tbl l ON s.student_id = l.student_id
    GROUP BY s.student_id
    ORDER BY s.student_id ASC
";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Login Counts</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .container { margin-top: 50px; }
        h2 {background-color: #3388FF; padding: 20px; color: white; font-size: 24px; font-weight: bold; border-radius: 5px; position: relative; }
        .table { margin-top: 20px; }
        .table thead { background-color: #155a8a; color: #fff; }
        .sidebar { height: 150vh; background-color: #343a40; padding: 15px; }
        .sidebar a { color: white; display: block; padding: 15px; font-size: 18px; text-decoration: none; }
        .sidebar a:hover { background-color: #495057; }
        .dashboard-content { padding: 20px; }
        .dashboard-header { background-color: #3388FF; padding: 20px; color: white; font-size: 24px; font-weight: bold; border-radius: 5px; position: relative; }
        .logout-btn { position: absolute; top: 60px; right: 85px; background-color: #dc3545; color: white; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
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
            <a href="pending_candidates.php" class="active"><i class="fas fa-user-clock"></i> PENDING REQUEST</a>
            <a href="view_login_counts.php" class="active"><i class="fas fa-address-book"></i> USER LOGIN TIME</a>
            <a href="set_dates.php"><i class="fas fa-hourglass-half"></i> DATE</a>
        </nav>
        <div class="container">
            <h2>SYSTEM USAGE TIME TRACKER</h2>
            <a href="login.php" class="btn btn-danger logout-btn">Logout</a>
            
            <!-- Table for Student Info and Latest Login Time -->
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Field of Study</th>
                        <th>Login Count</th>
                        <th>Latest Login Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['student_id']) ?></td>
                            <td><?= htmlspecialchars($row['firstname']) ?></td>
                            <td><?= htmlspecialchars($row['lastname']) ?></td>
                            <td><?= htmlspecialchars($row['field_of_study']) ?></td>
                            <td><?= htmlspecialchars($row['login_count']) ?></td>
                            <td><?= htmlspecialchars($row['latest_login_time']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <!-- Print Button -->
            <div class="text-center">
                <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print</button>
            </div>
        </div>
    </div>
</div>
</body>
</html>

