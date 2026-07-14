<?php
session_start();
include 'db_connection.php'; // Include your database connection file

// Check if the student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch notifications with candidate and student details
$sql = "
    SELECT 
        notifications.notification_id,
        notifications.view,
        candidate_tbl.candidate_id,
        candidate_tbl.student_id,
        student_tbl.firstname,
        student_tbl.lastname,
        student_tbl.gender,
        student_tbl.dob,
        student_tbl.year_of_study,
        student_tbl.field_of_study,
        student_tbl.image,
        candidate_tbl.position_name,
        candidate_tbl.request_date,
        candidate_tbl.status,
        notifications.message
    FROM notifications
    JOIN candidate_tbl ON notifications.candidate_id = candidate_tbl.candidate_id
    JOIN student_tbl ON candidate_tbl.student_id = student_tbl.student_id
    WHERE notifications.student_id = '$student_id'
";
$result = mysqli_query($conn, $sql);

// Initialize message variable
$statusMessage = '';

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        // Mark notification as seen when it's viewed
        if ($row['view'] == 0) {
            $update_sql = "UPDATE notifications SET view = 1 WHERE notification_id = {$row['notification_id']}";
            mysqli_query($conn, $update_sql);
        }

        // Check the message for different statuses
        if ($row['status'] === 'withdrawal') {
            $statusMessage = "Your candidate request has been successfully withdrawn.";
        } elseif (strpos($row['message'], 'accepted') !== false) {
            $statusMessage = "Your candidate request has been approved.";
        } elseif (strpos($row['message'], 'rejected') !== false) {
            $statusMessage = "Your candidate request has been rejected.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6;
            font-family: 'Poppins', sans-serif;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            margin-top: 50px;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.15);
            padding: 30px;
            width: 90%;
            max-width: 1200px;
        }

        h2 {
            color: #155a8a;
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
        }

        .table thead {
            background-color: #155a8a;
            color: #fff;
            font-size: 1rem;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9fbfd;
        }

        .candidate-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .candidate-image:hover {
            transform: scale(1.09);
        }

        .badge {
            font-size: 0.9em;
            font-weight: bold;
            border-radius: 5px;
            padding: 5px 10px;
        }

        .badge-viewed {
            background-color: #6c757d;
            color: #fff;
        }

        .badge-unviewed {
            background-color: #dc3545;
            color: #fff;
        }

        .btn-primary {
            background-color: #155a8a;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #123b5f;
        }

        .back-button-container {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .status-message {
            text-align: center;
            font-size: 1.2rem;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 15px;
        }

        .status-message.rejected {
            color: #dc3545;
        }

    </style>
</head>
<body>
<div class="container">
    <h2>Your Notifications</h2>

    <?php if ($statusMessage): ?>
        <div class="status-message <?php echo strpos($statusMessage, 'rejected') !== false ? 'rejected' : ''; ?>">
            <?php echo $statusMessage; ?>
        </div>
    <?php endif; ?>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Notification Id</th>
                <th>Image</th>
                <th>Candidate ID</th>
                <th>Student ID</th>
                <th>Firstname</th>
                <th>Lastname</th>
                <th>Gender</th>
                <th>Position</th>
                <th>Year of Study</th>
                <th>Request Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Re-execute the query to display notifications
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $viewBadgeClass = $row['view'] ? 'badge-viewed' : 'badge-unviewed';
                    $viewBadgeText = $row['view'] ? 'Viewed' : 'Unviewed';

                    // Convert BLOB image data to base64 for display
                    $imageData = base64_encode($row['image']);
                    $imageSrc = 'data:image/jpeg;base64,' . $imageData;

                    echo "<tr>
                            <td>{$row['notification_id']}</td>
                            <td><img src='" . $imageSrc . "' alt='Candidate Image' class='candidate-image'></td>
                            <td>{$row['candidate_id']}</td>
                            <td>{$row['student_id']}</td>
                            <td>{$row['firstname']}</td>
                            <td>{$row['lastname']}</td>
                            <td>{$row['gender']}</td>
                            <td>{$row['position_name']}</td>
                            <td>{$row['year_of_study']}</td>
                            <td>{$row['request_date']}</td>
                            <td><span class='badge $viewBadgeClass'>$viewBadgeText</span></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='10' class='text-center'>No notifications found.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="back-button-container">
        <a href="user_dashboard.php" class="btn btn-primary">Back to Dashboard</a>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
