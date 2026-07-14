<?php
// Start session
session_start();

// Include database connection
include('db_connection.php');

// Fetch total number of voters (students)
$sql_voters = "SELECT COUNT(student_id) AS total_voters FROM student_tbl";
$result_voters = mysqli_query($conn, $sql_voters);
$row_voters = mysqli_fetch_assoc($result_voters);
$total_voters = $row_voters['total_voters'];

// Fetch total number of students who voted (from votes_tbl)
$sql_voted = "SELECT COUNT(DISTINCT student_id) AS total_voted FROM votes_tbl";
$result_voted = mysqli_query($conn, $sql_voted);
$row_voted = mysqli_fetch_assoc($result_voted);
$total_voted = $row_voted['total_voted'];

// Fetch total number of accepted candidates (from candidate_tbl where status is 'accepted')
$sql_candidates = "SELECT COUNT(candidate_id) AS total_candidates FROM candidate_tbl WHERE status = 'accepted'";
$result_candidates = mysqli_query($conn, $sql_candidates);
$row_candidates = mysqli_fetch_assoc($result_candidates);
$total_candidates = $row_candidates['total_candidates'];

// Fetch candidates with their total votes
$sql_votes = "
    SELECT s.firstname, s.lastname, s.image, COUNT(v.vote_id) AS total_votes
    FROM candidate_tbl c
    LEFT JOIN votes_tbl v ON c.candidate_id = v.candidate_id
    LEFT JOIN student_tbl s ON c.student_id = s.student_id
    WHERE c.status = 'accepted'
    GROUP BY c.candidate_id
";

$result_votes = mysqli_query($conn, $sql_votes);

// Prepare data for the graph
$candidates = [];
$totalVotes = [];
$images = [];

while ($row = mysqli_fetch_assoc($result_votes)) {
    $candidates[] = $row['firstname'] . ' ' . $row['lastname'];
    $totalVotes[] = $row['total_votes'];
    // Assuming the image is stored as binary data in the database
    $images[] = 'data:image/jpeg;base64,' . base64_encode($row['image']);
}

// Close database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | College Election Management System</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: url('your_background_image.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
        }

        .dashboard-container {
            margin-top: 50px;
        }

        .sidebar {
            height: 150vh;
            background-color: #343a40;
            padding: 15px;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 15px;
            font-size: 18px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .dashboard-content {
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
            position: relative;
            font-weight: bold;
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

        .card {
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        .card-title {
            font-size: 22px;
            font-weight: bold;
        }

        .icon-container {
            font-size: 30px;
            color: white;
            margin-bottom: 10px;
        }

        /* Bar Chart Section */
        .chart-container {
            margin-top: 50px;
            padding: 20px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .chart-container h3 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
        }

        /* Custom tooltip styles */
        .chartjs-tooltip {
            background: white;
            border-radius: 3px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            padding: 10px;
        }

        .chartjs-tooltip img {
            width: 50px;
            height: 50px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 sidebar">
                <a href="dashboard_admin.php"><i class="fas fa-home"></i> HOME </a>
                <a href="view_candidate.php"><i class="fas fa-list"></i> VIEW CANDIDATES</a>
                <a href="view_students.php"><i class="fas fa-users"></i> STUDENTS</a>
                <a href="election_report.php"><i class="fas fa-chart-bar"></i> ELECTION REPORT</a>
                <a href="pending_candidates.php" class="active"><i class="fas fa-user-clock"></i> PENDING REQUEST</a>
                <a href="view_login_counts.php" class="active"><i class="fas fa-address-book"></i> USER LOGIN TIME</a>
                <a href="set_dates.php"><i class="fas fa-hourglass-half"></i> DATE</a>
            </nav>

            <!-- Main Dashboard Content -->
            <div class="col-md-9 col-lg-10 dashboard-content">
                <div class="dashboard-header">
                    ADMINISTRATOR DASHBOARD
                    <!-- Logout Button -->
                    <a href="login.php" class="logout-btn">Logout</a>
                </div>

                <!-- Dashboard Overview Cards -->
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="card bg-info text-white">
                            <div class="card-body" onclick="window.location.href='view_students.php'">
                                <div class="icon-container">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h5 class="card-title">Voters</h5>
                                <p class="card-text"><?php echo $total_voters; ?> Registered</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card bg-success text-white">
                            <div class="card-body" onclick="window.location.href='view_students.php'">
                                <div class="icon-container">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <h5 class="card-title">Voted</h5>
                                <p class="card-text"><?php echo $total_voted; ?> Voted</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body" onclick="window.location.href='view_candidate.php'">
                                <div class="icon-container">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                                <h5 class="card-title">Candidates</h5>
                                <p class="card-text"><?php echo $total_candidates; ?> Running</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card bg-danger text-white">
                            <div class="card-body" onclick="window.location.href='election_report.php'">
                                <div class="icon-container">
                                    <i class="fas fa-chart-bar"></i>
                                </div>
                                <h5 class="card-title">Election Results</h5>
                                <p class="card-text">View Result</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bar Chart for Candidate Votes -->
                <div class="chart-container">
                    <h3>Candidate Votes</h3>
                    <canvas id="votesChart"></canvas>
                </div>

            </div>

        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        // Data from PHP
        const candidates = <?php echo json_encode($candidates); ?>;
        const totalVotes = <?php echo json_encode($totalVotes); ?>;
        const images = <?php echo json_encode($images); ?>;

        const ctx = document.getElementById('votesChart').getContext('2d');
        const votesChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: candidates,
                datasets: [{
                    label: 'Votes',
                    data: totalVotes,
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                tooltips: {
                    enabled: false, // Disable default tooltips
                    custom: function(tooltipModel) {
                        // Create custom tooltip element
                        var tooltipEl = document.getElementById('chartjs-tooltip');

                        // If no tooltip, hide it
                        if (!tooltipModel.opacity) {
                            tooltipEl.style.opacity = 0;
                            return;
                        }

                        // Set custom content (image and text)
                        if (tooltipModel.dataPoints) {
                            const index = tooltipModel.dataPoints[0].index;
                            const image = images[index];
                            const candidateName = candidates[index];
                            const voteCount = totalVotes[index];

                            // Set image and text
                            tooltipEl.innerHTML = `<img src="${image}" alt="Candidate Image"><p>${candidateName}: ${voteCount} votes</p>`;
                        }

                        // Set position of tooltip
                        const position = this._chart.canvas.getBoundingClientRect();
                        tooltipEl.style.left = position.left + window.pageXOffset + tooltipModel.caretX + 'px';
                        tooltipEl.style.top = position.top + window.pageYOffset + tooltipModel.caretY + 'px';
                        tooltipEl.style.opacity = 1;
                    }
                }
            }
        });

        // Append the custom tooltip element to the body
        document.body.insertAdjacentHTML('beforeend', '<div id="chartjs-tooltip" class="chartjs-tooltip"></div>');
    </script>
</body>
</html>
