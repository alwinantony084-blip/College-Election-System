<?php
session_start();
include 'db_connection.php';

// Check if the user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch student details from the database
$student_id = $_SESSION['student_id'];
$sql = "SELECT * FROM student_tbl WHERE student_id = '$student_id'";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $student = mysqli_fetch_assoc($result);
} else {
    echo "Student details not found.";
    exit();
}

$notif_sql = "SELECT COUNT(*) AS notif_count FROM notifications WHERE student_id = '$student_id' AND view = 0";
$notif_result = mysqli_query($conn, $notif_sql);
$notif_count = mysqli_fetch_assoc($notif_result)['notif_count'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f1f1f1;
            margin: 0;
            padding: 0;
        }

        .dashboard-container {
            display: flex;
            height: 100vh;
        }

        .sidebar {
            background-color: #0056b3;
            color: white;
            width: 260px;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar h4 {
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 40px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            margin: 15px 0;
            padding: 12px 20px;
            width: 100%;
            border-radius: 5px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
        }

        .sidebar a:hover {
            background-color: #004080;
        }

        .sidebar a i {
            margin-right: 15px;
        }

        .sidebar .logout-btn {
            margin-top: auto;
            background-color: #dc3545;
            color: white;
            padding: 12px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            width: 100%;
            transition: all 0.3s ease;
        }

        .sidebar .logout-btn:hover {
            background-color: #c82333;
        }

        .main-content {
            flex: 1;
            padding: 50px;
            overflow-y: auto;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0px 6px 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #007bff;
            color: white;
            font-size: 1.6rem;
            font-weight: 600;
            text-align: center;
            padding: 20px;
            border-radius: 12px 12px 0 0;
        }

        .card-body {
            padding: 30px;
            text-align: center;
        }

        .profile-image {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
            border: 4px solid #fff;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.2);
        }

        .profile-image:hover {
            transform: scale(1.3);
        }

        .table {
            margin-top: 20px;
            font-size: 16px;
            width: 100%;
        }

        .table th {
            background-color: #007bff;
            color: white;
        }

        .table td {
            background-color: #f9f9f9;
        }

        .table tr:hover td {
            background-color: #e6f7ff;
        }

        .notification-icon {
            display: flex;
            align-items: center;
            font-size: 20px;
            color: white;
            margin: 10px 0;
            padding: 12px 20px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .notification-icon:hover {
            background-color: #004080;
        }

        .badge {
            background-color: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            margin-left: 10px;
            font-size: 14px;
        }

        .card-table {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }

        .card-table .card {
            width: 250px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .card-table .card i {
            font-size: 40px;
            margin-bottom: 15px;
            color: #007bff;
        }
    </style>
</head>

<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h4>Student Dashboard</h4>
            <a href="request_candidate.php"><i class="fas fa-user-plus"></i> Request as Candidate</a>
            <a href="voting.php"><i class="fas fa-vote-yea"></i> Voting</a>
            <a href="withdrawal.php"><i class="fas fa-undo"></i> Withdrawal</a>
            <a href="notification.php" class="notification-icon">
                <i class="fas fa-bell"></i> Notifications
                <?php if ($notif_count > 0) : ?>
                    <span class="badge"><?= $notif_count ?></span>
                <?php endif; ?>
            </a>
            <button class="logout-btn" onclick="window.location.href='login.php';"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="card">
                <div class="card-header">
                    Welcome, <?= htmlspecialchars($student['firstname']) ?>!
                </div>
                <div class="card-body">
                    <!-- Display student photo -->
                    <?php if (!empty($student['image'])): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($student['image']) ?>" alt="Profile Picture" class="profile-image">
                    <?php else: ?>
                        <img src="uploads/default_profile.png" alt="Default Profile" class="profile-image">
                    <?php endif; ?>

                    <div class="card-table">
                        <!-- Display student details as cards -->
                        <div class="card">
                            <i class="fas fa-id-card"></i>
                            <h5>Student ID</h5>
                            <p><?= htmlspecialchars($student['student_id']) ?></p>
                        </div>
                        <div class="card">
                            <i class="fas fa-user"></i>
                            <h5>Name</h5>
                            <p><?= htmlspecialchars($student['firstname']) ?> <?= htmlspecialchars($student['lastname']) ?></p>
                        </div>
                        <div class="card">
                            <i class="fas fa-calendar-alt"></i>
                            <h5>Date of Birth</h5>
                            <p><?= htmlspecialchars($student['dob']) ?></p>
                        </div>
                    </div>

                    <div class="card-table">
                        <!-- Additional student details -->
                        <div class="card">
                            <i class="fas fa-cogs"></i>
                            <h5>Batch</h5>
                            <p><?= htmlspecialchars($student['year_of_study']) ?></p>
                        </div>
                        <div class="card">
                            <i class="fas fa-graduation-cap"></i>
                            <h5>Department</h5>
                            <p><?= htmlspecialchars($student['field_of_study']) ?></p>
                        </div>
                        <div class="card">
                            <i class="fas fa-chart-line"></i>
                            <h5>CGPA</h5>
                            <p><?= htmlspecialchars($student['cgpa']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html> 