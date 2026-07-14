<?php
session_start();
include 'db_connection.php';

// Handle form submission to set or update dates
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_date = $_POST['request_date'] ?? null;
    $voting_date = $_POST['voting_date'] ?? null;

    // Check if "Request as Candidate" date exists
    if ($request_date) {
        $check_sql = "SELECT * FROM important_dates WHERE date_type = 'request'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            // If exists, update the date
            $sql = "UPDATE important_dates SET date_value = '$request_date' WHERE date_type = 'request'";
        } else {
            // If doesn't exist, insert new date
            $sql = "INSERT INTO important_dates (date_type, date_value) VALUES ('request', '$request_date')";
        }

        mysqli_query($conn, $sql);
    }

    // Check if "Voting Date" exists
    if ($voting_date) {
        $check_sql = "SELECT * FROM important_dates WHERE date_type = 'voting'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            // If exists, update the date
            $sql = "UPDATE important_dates SET date_value = '$voting_date' WHERE date_type = 'voting'";
        } else {
            // If doesn't exist, insert new date
            $sql = "INSERT INTO important_dates (date_type, date_value) VALUES ('voting', '$voting_date')";
        }

        mysqli_query($conn, $sql);
    }

    $message = "Dates updated successfully!";
}

// Handle removal of dates
if (isset($_POST['remove_request_date'])) {
    $sql = "DELETE FROM important_dates WHERE date_type = 'request'";
    mysqli_query($conn, $sql);
    $message = "Request as Candidate date removed.";
}

if (isset($_POST['remove_voting_date'])) {
    $sql = "DELETE FROM important_dates WHERE date_type = 'voting'";
    mysqli_query($conn, $sql);
    $message = "Voting date removed.";
}

// Fetch current dates
$sql = "SELECT date_type, date_value FROM important_dates";
$result = mysqli_query($conn, $sql);
$dates = [];
while ($row = mysqli_fetch_assoc($result)) {
    $dates[$row['date_type']] = $row['date_value'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Important Dates</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f9fc;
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
            padding: 9px;
            font-size: 18px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .sidebar a:hover {
            background-color: #495057;
        }

        .content {
            margin-left: 260px;
            padding: 20px;
        }

        .header {
            background-color: #007bff;
            padding: 15px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 20px;
            margin: 0;
        }

        .btn-logout {
            background-color: #dc3545;
            color: #fff;
            border: none;
            padding: 8px 16px;
            border-radius: 4px;
        }

        .btn-logout:hover {
            background-color: #c82333;
        }

        .card {
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-bottom: 20px;
        }

        .card h2 {
            color: #007bff;
            margin-bottom: 20px;
        }

        .btn-remove {
            background-color: #dc3545;
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .btn-remove:hover {
            background-color: #c82333;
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

<div class="content">
    <div class="header">
        <h1>Manage Important Dates</h1>
        <button class="btn-logout" onclick="window.location.href='login.php';">Logout</button>
    </div>
    <div class="card">
        <h2>Set Dates</h2>
        <?php if (isset($message)): ?>
            <div class="alert alert-success"><?= $message ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="form-group">
                <label for="request_date">Request as Candidate Date</label>
                <input type="date" name="request_date" id="request_date" class="form-control" value="<?= $dates['request'] ?? '' ?>">
            </div>
            <button type="submit" class="btn btn-primary">Set Request Date</button>
            <?php if (isset($dates['request'])): ?>
                <button type="submit" name="remove_request_date" class="btn btn-remove">Remove Request Date</button>
            <?php endif; ?>
            <hr>
            <div class="form-group">
                <label for="voting_date">Voting Date</label>
                <input type="date" name="voting_date" id="voting_date" class="form-control" value="<?= $dates['voting'] ?? '' ?>">
            </div>
            <button type="submit" class="btn btn-primary">Set Voting Date</button>
            <?php if (isset($dates['voting'])): ?>
                <button type="submit" name="remove_voting_date" class="btn btn-remove">Remove Voting Date</button>
            <?php endif; ?>
        </form>
    </div>
</div>
</body>
</html>
