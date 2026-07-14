<?php
// Include the database connection file
include 'db_connection.php';

// Handle Accept or Reject button clicks
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $candidate_id = mysqli_real_escape_string($conn, $_POST['candidate_id']);

    // Fetch candidate details for notifications
    $sql_candidate = "SELECT c.candidate_id, s.firstname, s.lastname, s.gender, s.year_of_study, c.position_name,c.request_date, s.student_id, s.image 
                      FROM candidate_tbl c 
                      JOIN student_tbl s ON c.student_id = s.student_id 
                      WHERE c.candidate_id='$candidate_id'";
    $candidate_result = mysqli_query($conn, $sql_candidate);
    $candidate = mysqli_fetch_assoc($candidate_result);

    if ($candidate) {
        // Extract the student_id
        $student_id = $candidate['student_id'];

        if (isset($_POST['accept'])) {
            // Update status to 'accepted'
            $sql_update = "UPDATE candidate_tbl SET status='accepted' WHERE candidate_id='$candidate_id'";
            if (mysqli_query($conn, $sql_update)) {
                // Insert notification for accepted status
                $notification_msg = mysqli_real_escape_string($conn, "Your request to be a candidate has been accepted.");
                $sql_notification = "INSERT INTO notifications(candidate_id, student_id, message) 
                                      VALUES ('$candidate_id', '$student_id', '$notification_msg')";
                mysqli_query($conn, $sql_notification);
            }
        } elseif (isset($_POST['reject'])) {
            // Update status to 'rejected'
            $sql_update = "UPDATE candidate_tbl SET status='rejected' WHERE candidate_id='$candidate_id'";
            if (mysqli_query($conn, $sql_update)) {
                // Insert notification for rejected status
                $notification_msg = mysqli_real_escape_string($conn, "Your request to be a candidate has been rejected.");
                $sql_notification = "INSERT INTO notifications(candidate_id, student_id, message) 
                                      VALUES ('$candidate_id', '$student_id', '$notification_msg')";
                mysqli_query($conn, $sql_notification);
            }
        }

        // Refresh the page after the update
        header("Location: pending_candidates.php");
        exit();
    }
}

// Fetch pending candidates with additional details from student_tbl
$sql = "SELECT c.candidate_id, c.student_id, c.position_name, c.status, c.request_date, 
               s.firstname, s.lastname, s.gender, s.dob, s.year_of_study, s.field_of_study, s.cgpa , s.image
        FROM candidate_tbl c 
        JOIN student_tbl s ON c.student_id = s.student_id 
        WHERE c.status = 'pending'";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Candidates | Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <style>
        body {
            background: url('your_background_image.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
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
        .table-container {
            margin-top: 20px;
        }
        .accept-btn, .reject-btn {
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
        }
        .accept-btn {
            background-color: #28a745;
        }
        .accept-btn:hover {
            background-color: #218838;
        }
        .reject-btn {
            background-color: #dc3545;
        }
        .reject-btn:hover {
            background-color: #c82333;
        }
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

<div class="sidebar">
    <a href="dashboard_admin.php"><i class="fas fa-home"></i> HOME</a>
    <a href="view_candidate.php"><i class="fas fa-users"></i> VIEW CANDIDATES</a>
    <a href="view_students.php"><i class="fas fa-user-graduate"></i> STUDENTS</a>
    <a href="election_report.php"><i class="fas fa-chart-bar"></i> ELECTION REPORT</a>
    <a href="pending_candidates.php" class="active"><i class="fas fa-user-clock"></i> PENDING REQUEST</a>
    <a href="view_login_counts.php"><i class="fas fa-address-book"></i> USER LOGIN TIME</a>
    <a href="set_dates.php"><i class="fas fa-hourglass-half"></i> DATE</a>
</div>

<div class="dashboard-content">
    <div class="dashboard-header">
        PENDING CANDIDATE REQUEST
        <button class="logout-btn" onclick="window.location.href='login.php'">Logout</button>
    </div>

    <div class="table-container">
        <table id="pendingCandidatesTable" class="table table-bordered table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>Image</th>
                    <th>Candidate ID</th>
                    <th>Student ID</th>
                    <th>Firstname</th>
                    <th>Lastname</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Field of Study</th>
                    <th>Position</th>
                    <th>Year of Study</th>
                    <th>Cgpa</th>
                    <th>Request Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $imageSrc = !empty($row['image']) ? 'data:image/jpeg;base64,' . base64_encode($row['image']) : 'path_to_default_image.jpg';

            echo "<tr>";
            echo "<td><img src='" . $imageSrc . "' alt='Student Image' class='img-thumbnail'></td>";
            echo "<td>" . htmlspecialchars($row['candidate_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['student_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['firstname']) . "</td>";
            echo "<td>" . htmlspecialchars($row['lastname']) . "</td>";
            echo "<td>" . htmlspecialchars($row['gender']) . "</td>";
            echo "<td>" . htmlspecialchars($row['dob']) . "</td>";
            echo "<td>" . htmlspecialchars($row['field_of_study']) . "</td>";
            echo "<td>" . htmlspecialchars($row['position_name']) . "</td>";
            echo "<td>" . htmlspecialchars($row['year_of_study']) . "</td>";
            echo "<td>" . htmlspecialchars($row['cgpa']) . "</td>";
            echo "<td>" . htmlspecialchars($row['request_date']) . "</td>";
            echo "<td>
                <form method='POST'>
                    <input type='hidden' name='candidate_id' value='" . htmlspecialchars($row['candidate_id']) . "'>
                    <button type='submit' name='accept' class='accept-btn'><i class='fas fa-check'></i> Accept</button>
                    <button type='submit' name='reject' class='reject-btn'><i class='fas fa-times'></i> Reject</button>
                </form>
            </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='11'>No pending candidates.</td></tr>";
    }
    ?>
</tbody>

        </table>
    </div>
</div>

<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- DataTables JS -->
<script
