<?php
session_start();
include 'db_connection.php';

// Check if the user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id']; 

// Fetch the request period
$sql_dates = "SELECT * FROM important_dates WHERE date_type = 'request'";
$result_dates = mysqli_query($conn, $sql_dates);

if ($result_dates && mysqli_num_rows($result_dates) > 0) {
    $dates_data = mysqli_fetch_assoc($result_dates);

    $request_date = new DateTime($dates_data['date_value']); // Request date
    $current_date = new DateTime(); // Current date

    // Check if the request period is valid
    if ($current_date < $request_date) {
        echo "<script>alert('Withdrawal has not opened yet.'); window.location.href='user_dashboard.php';</script>";
        exit();
    } elseif ($current_date > $request_date->modify('+1 day')) { // Include requests on the same day
        echo "<script>alert('withdrawal has closed.'); window.location.href='user_dashboard.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('Unable to retrieve request period. Please contact the administrator.'); window.location.href='user_dashboard.php';</script>";
    exit();
}

// Handle withdrawal action
if (isset($_POST['withdraw']) && isset($_POST['candidate_id'])) {
    $candidate_id = intval($_POST['candidate_id']);
    
    // Update the status to 'withdrawal'
    $update_sql = "UPDATE candidate_tbl SET status = 'withdrawal' 
               WHERE candidate_id = '$candidate_id' 
               AND student_id = '$student_id' 
               AND status IN ('pending', 'accepted')";

    $update_result = mysqli_query($conn, $update_sql);
    
    if ($update_result) {
        $message = "You have successfully withdrawn your application.";
    } else {
        $message = "Unable to process the withdrawal. Please try again.";
    }
}

// Fetch candidate details
$sql = "SELECT c.*, s.image, s.firstname, s.lastname 
        FROM candidate_tbl c 
        JOIN student_tbl s ON c.student_id = s.student_id 
        WHERE c.student_id = '$student_id' AND c.status IN ('pending', 'accepted')";
$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Your Applications</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
            padding: 20px;
        }
        .heading {
            text-align: center;
            margin-bottom: 30px;
            font-size: 32px;
            font-weight: 600;
            color: #007bff;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 20px;
        }
        .table {
            margin-top: 20px;
        }
        .table th {
            background-color: #007bff;
            color: white;
        }
        .table td {
            vertical-align: middle;
        }
        .profile-image {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            transition: transform 0.3s ease-in-out;
        }
        .profile-image:hover {
            transform: scale(1.5);
        }
        .btn-withdraw {
            background-color: #dc3545;
            color: white;
        }
        .btn-withdraw:hover {
            background-color: #c82333;
        }
        .message {
            margin-top: 20px;
            font-size: 16px;
            font-weight: bold;
        }
        .message.success {
            color: green;
        }
        .message.error {
            color: red;
        }
        .action-buttons {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .action-buttons a {
            text-decoration: none;
            font-size: 16px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .action-buttons .back {
            background: #007bff;
            color: white;
        }

        .action-buttons .back:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1 class="heading">Manage Your Applications</h1>
        <div class="action-buttons">
            <a href="user_dashboard.php" class="back">Back</a>
            </div>

        <?php if (isset($message)): ?>
            <div class="message <?= strpos($message, 'successfully') !== false ? 'success' : 'error' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Candidate ID</th>
                            <th>Student Name</th>
                            <th>Position Name</th>
                            <th>Supply</th>
                            <th>Status</th>
                            <th>Request Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && mysqli_num_rows($result) > 0): ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr>
                                    <td>
                                        <img 
                                            src="<?= $row['image'] ? 'data:image/jpeg;base64,' . base64_encode($row['image']) : 'uploads/default_profile.png' ?>" 
                                            alt="Profile Picture" 
                                            class="profile-image"
                                        >
                                    </td>
                                    <td><?= htmlspecialchars($row['candidate_id']) ?></td>
                                    <td><?= htmlspecialchars($row['firstname']) ?> <?= htmlspecialchars($row['lastname']) ?></td>
                                    <td><?= htmlspecialchars($row['position_name']) ?></td>
                                    <td><?= htmlspecialchars($row['supply']) ?></td>
                                    <td><?= htmlspecialchars($row['status']) ?></td>
                                    <td><?= htmlspecialchars($row['request_date']) ?></td>
                                    <td>
                                        <form method="POST" action="">
                                            <input type="hidden" name="candidate_id" value="<?= htmlspecialchars($row['candidate_id']) ?>">
                                            <button 
                                                type="submit" 
                                                name="withdraw" 
                                                class="btn btn-withdraw" 
                                                <?= ($row['status'] == 'withdrawal') ? 'disabled' : '' ?>
                                            >
                                                Withdraw
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No applications available for withdrawal.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
