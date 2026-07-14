<?php
// Include database connection
include 'db_connection.php';

// Check for position filter
$positionFilter = isset($_GET['position']) ? $_GET['position'] : '';

// Query to fetch accepted and rejected candidates from candidate_tbl (including position_name)
$sql = "
    SELECT c.candidate_id, s.firstname, s.lastname, s.image, c.position_name, c.status,
           COUNT(v.vote_id) AS total_votes 
    FROM candidate_tbl c
    LEFT JOIN student_tbl s ON c.student_id = s.student_id
    LEFT JOIN votes_tbl v ON c.candidate_id = v.candidate_id
    WHERE c.status IN ('accepted', 'rejected')"
    . ($positionFilter ? " AND c.position_name = '$positionFilter'" : "") . "
    GROUP BY c.candidate_id, s.firstname, s.lastname, s.image, c.position_name, c.status
";

$result = mysqli_query($conn, $sql);

// Check for export functionality
if (isset($_GET['export'])) {
    // Re-fetch data without limit and filtering to export all results
    $exportResult = mysqli_query($conn, $sql);

    header("Content-Type: application/xls");
    header("Content-Disposition: attachment; filename=election_report.xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    // Output table header
    echo "Position\tCandidate Name\tTotal Votes\n";
    
    // Output data
    while ($row = mysqli_fetch_assoc($exportResult)) {
        echo $row["position_name"] . "\t" . $row["firstname"] . " " . $row["lastname"] . "\t" . $row["total_votes"] . "\n";
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Report | Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        /* Same styles as your original code */
        body {
            background: url('your_background_image.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            height: 100vh;
        }
        .sidebar {
            height: 100vh;
            background-color: #343a40;
            padding: 15px;
            position: fixed;
            top: 0;
            left: 0;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 15px;
            font-size: 18px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .sidebar a:hover {
            background-color: #495057;
        }
        .content {
            flex-grow: 1;
            padding: 20px;
            margin-left: 240px;
        }
        .top-header {
            background-color: #3388FF;
            color: white;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 5px;
        }
        .top-header h1 {
            font-size: 1.8rem;
            font-weight: bold;
        }
        .top-header .logout-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }
        .report-section {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
        }
        .report-section h2 {
            color: #3388FF;
            margin-bottom: 20px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th, table td {
            padding: 12px;
            border: 1px solid #dee2e6;
            text-align: left;
        }
        table th {
            background-color: #343a40;
            color: white;
        }
        .rejected-row {
            background-color: #f8d7da;
            color: #721c24;
        }
        table img {
            width: 50px;
            height: 50px;
            transition: transform 0.3s ease;
        }
        table img:hover {
            transform: scale(2.5);
        }
    </style>
</head>
<body>

    <!-- Sidebar Section -->
    <div class="sidebar">
        <a href="dashboard_admin.php"><i class="fas fa-home"></i> HOME</a>
        <a href="view_candidate.php"><i class="fas fa-users"></i> VIEW CANDIDATES</a>
        <a href="view_students.php"><i class="fas fa-user-graduate"></i> STUDENTS</a>
        <a href="election_report.php" class="active"><i class="fas fa-chart-bar"></i> ELECTION REPORT</a>
        <a href="pending_candidates.php"><i class="fas fa-user-clock"></i> PENDING REQUEST</a>
        <a href="view_login_counts.php" class="active"><i class="fas fa-address-book"></i> USER LOGIN TIME</a>
        <a href="set_dates.php"><i class="fas fa-hourglass-half"></i> DATE</a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <!-- Top Header -->
        <div class="top-header">
            <h1>ELECTION REPORTS</h1>
            <button class="logout-btn" onclick="window.location.href='login.php'">Logout</button>
        </div>

        <!-- Report Section -->
        <div class="report-section">
            <h2>Election Results</h2>

            <!-- Sorting and Export/Print Buttons -->
            <div class="d-flex justify-content-between mb-3">
                <!-- Sort Dropdown Form -->
                <form method="GET" action="election_report.php" class="form-inline">
                    <label for="position" class="mr-2">Sort by Position:</label>
                    <select name="position" id="position" class="form-control mr-2" onchange="this.form.submit()">
                        <option value="">Sort by Position</option>
                        <option value="College chairman">COLLEGE CHAIRMAN</option>
                        <option value="Vice Chairman">VICE CHAIRPERSON</option>
                        <option value="College Leader">COLLEGE LEADER</option>
                        <option value="Arts Secretary">ARTS SECRETARY</option>
                        <option value="Sports Secretary">SPORTS SECRETARY</option>
                        <option value="Academics Secretary">ACADEMICS SECRETARY</option>
                    </select>
                    <button type="submit" class="btn btn-success">Sort</button>
                </form>

                <!-- Export and Print Buttons -->
                <div>
                    <a href="election_report.php?export=1" class="btn btn-info"><i class="fas fa-file-excel"></i> Export to Excel</a>
                    <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print</button>
                </div>
            </div>

            <!-- Election Results Table -->
            <table>
                <thead>
                    <tr>
                        <th>Position</th>
                        <th>Candidate</th>
                        <th>Image</th>
                        <th>Total Votes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $winners = [];

                    // Display results
                    if (mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                            $imageData = base64_encode($row['image']);
                            $imageSrc = 'data:image/jpeg;base64,' . $imageData;
                            $rowClass = ($row['status'] == 'rejected') ? 'rejected-row' : '';
                            echo "<tr class='" . $rowClass . "'>";
                            echo "<td>" . $row['position_name'] . "</td>";
                            echo "<td>" . $row['firstname'] . " " . $row['lastname'] . "</td>";
                            echo "<td><img src='" . $imageSrc . "' alt='" . $row['firstname'] . "'></td>";
                            echo "<td>" . $row['total_votes'] . "</td>";
                            echo "</tr>";

                            // Track winner for each position
                            $position = $row['position_name'];
                            if (!isset($winners[$position]) || $row['total_votes'] > $winners[$position]['total_votes']) {
                                $winners[$position] = $row;
                            }
                        }
                    } else {
                        echo "<tr><td colspan='4'>No election results available.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <!-- Winner Announcement -->
            <div class="mt-4">
                <h3>Winners:</h3>
                <?php
                if (!empty($winners)) {
                    foreach ($winners as $position => $winner) {
                        echo "<p><strong>" . $position . ":</strong> " . $winner['firstname'] . " " . $winner['lastname'] . " (Votes: " . $winner['total_votes'] . ")</p>";
                    }
                } else {
                    echo "<p>No winners to display.</p>";
                }
                ?>
            </div>
        </div>
    </div>

</body>
</html>
