<?php
session_start();  // Start session to track logged-in user

// Ensure the user is logged in
if (!isset($_SESSION['student_id'])) {
    echo "<script>alert('Please log in first!'); window.location.href='login.php';</script>";
    exit();
}

// Include the database connection file
include 'db_connection.php';

// Fetch the logged-in student details from student_tbl using student_id from session
$student_id = $_SESSION['student_id'];
$sql_student = "SELECT * FROM student_tbl WHERE student_id = '$student_id'";
$result_student = mysqli_query($conn, $sql_student);
$student_data = mysqli_fetch_assoc($result_student);

// Pre-fill the form with student details if available
$firstname = $student_data['firstname'];
$lastname = $student_data['lastname'];
$gender = $student_data['gender'];
$dob = $student_data['dob'];
$field_of_study = $student_data['field_of_study'];
$year_of_study = $student_data['year_of_study'];
$cgpa = $student_data['cgpa'];

$imageData = base64_encode($student_data['image']); // Assuming image is stored as a BLOB

// Fetch candidate request date from important_dates table
$sql_dates = "SELECT * FROM important_dates WHERE date_type = 'request'";
$result_dates = mysqli_query($conn, $sql_dates);
$dates_data = mysqli_fetch_assoc($result_dates);

$request_date = new DateTime($dates_data['date_value']); // Request date
$current_date = new DateTime(); // Current date

// Check if the request period is valid
if ($current_date < $request_date) {
    echo "<script>alert('Candidate request has not opened yet.'); window.location.href='user_dashboard.php';</script>";
    exit();
} elseif ($current_date > $request_date->modify('+1 day')) { // Include requests on the same day
    echo "<script>alert('Candidate request has closed.'); window.location.href='user_dashboard.php';</script>";
    exit();
}

// Check if the student has already sent a candidate request
$sql_check_request = "SELECT * FROM candidate_tbl WHERE student_id = '$student_id'";
$result_check_request = mysqli_query($conn, $sql_check_request);
$request_exists = mysqli_num_rows($result_check_request) > 0; // True if a request exists

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && !$request_exists) {
    $position_name = mysqli_real_escape_string($conn, $_POST['position_name']);
    $supply = mysqli_real_escape_string($conn, $_POST['supply']);
    $cgpa = mysqli_real_escape_string($conn, $_POST['cgpa']);
    $status = 'pending';

    // Check for eligibility (age and supply)
    $dobDate = new DateTime($dob);
    $currentDate = new DateTime();
    $age = $currentDate->diff($dobDate)->y;

    if ($age < 18) {
        echo "<script>alert('You are not eligible to request as a candidate because you are under 18 years old.'); window.location.href='request_candidate.php';</script>";
        exit();
    }

    if ($supply == "Yes") {
        echo "<script>alert('You cannot request as a candidate because you have a supply.'); window.location.href='request_candidate.php';</script>";
        exit();
    }

    // Insert the request into candidate_tbl
    $sql = "INSERT INTO candidate_tbl (student_id, position_name, supply, status) 
            VALUES ('$student_id', '$position_name', '$supply', '$status')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Request sent to admin successfully.'); window.location.href='user_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: Could not send request.'); window.location.href='request_candidate.php';</script>";
    }

    // Close database connection
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request as Candidate</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <style>
        /* CSS styles */
        body {
            background-image: url('background_image1.jpg');
            background-position: cover; /* Center the background image */
            font-family: 'Poppins', sans-serif;
            color: #2c3e50;
            height: 100vh; /* Full screen height */
            margin: 0;
        }
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background-color: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
            font-weight: bold;
            color: #4CAF50;
        }
        .image-container {
            text-align: center;
            margin-top: 20px;
        }
        .image-container img {
            max-width: 350px; /* Increased image size */
            max-height: 180px; /* Increased image size */
            border-radius: 0%; /* Square image border */
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h1>Request as Candidate</h1>
    <form action="request_candidate.php" method="POST">
        <!-- Student ID is fetched from session -->
        <input type="hidden" name="student_id" value="<?= $student_id ?>">

        <!-- First Name -->
        <div class="form-group">
            <label for="firstname">First Name</label>
            <input type="text" class="form-control" id="firstname" name="firstname" value="<?= $firstname ?>" readonly>
        </div>

        <!-- Last Name -->
        <div class="form-group">
            <label for="lastname">Last Name</label>
            <input type="text" class="form-control" id="lastname" name="lastname" value="<?= $lastname ?>" readonly>
        </div>

        <!-- Gender -->
        <div class="form-group">
            <label for="gender">Gender</label>
            <input type="text" class="form-control" id="gender" name="gender" value="<?= $gender ?>" readonly>
        </div>

        <!-- Date of Birth -->
        <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input type="date" class="form-control" id="dob" name="dob" value="<?= $dob ?>" readonly>
        </div>

        <!-- Field of Study -->
        <div class="form-group">
            <label for="fieldOfStudy">Field of Study</label>
            <input type="text" class="form-control" id="fieldOfStudy" name="field_of_study" value="<?= $field_of_study ?>" readonly>
        </div>

        <!-- Position -->
        <div class="form-group">
            <label for="position_name">Position</label>
            <select class="form-control" id="position_name" name="position_name" <?= $request_exists ? 'disabled' : 'required' ?>>
                <option value="" disabled selected>Select Position</option>
                <option value="College Chairman">COLLEGE CHAIRMAN</option>
                <option value="Vice Chairman">VICE CHAIRPERSON</option>
                <option value="College Leader">COLLEGE LEADER</option>
                <option value="Arts Secretary">ARTS SECRETARY</option>
                <option value="Sports Secretary">SPORTS SECRETARY</option>
                <option value="Academics Secretary">ACADEMICS SECRETARY</option>
            </select>
        </div>

        <!-- Supply -->
        <div class="form-group">
            <label for="supply">Do you have a supply?</label>
            <select class="form-control" id="supply" name="supply" <?= $request_exists ? 'disabled' : 'required' ?>>
                <option value="No">No</option>
                <option value="Yes">Yes</option>
            </select>
        </div>

        <!-- CGPA -->
        <div class="form-group">
            <label for="cgpa">Latest CGPA</label>
            <input type="number" step="0.01" class="form-control" id="cgpa" name="cgpa" value="<?= $cgpa ?>" readonly>
        </div>

        <!-- Display Image -->
        <div class="image-container">
            <img src="data:image/jpeg;base64,<?= $imageData ?>" alt="Student Image">
        </div>

        <?php if ($request_exists): ?>
            <button type="button" class="btn btn-danger btn-block" disabled>You have already sent a candidate request</button>
        <?php else: ?>
            <button type="submit" class="btn btn-success btn-block">Send to Admin</button>
        <?php endif; ?>

        <button type="button" class="btn btn-secondary btn-block" onclick="window.location.href='user_dashboard.php'">Close</button>
    </form>
</div>

</body>
</html>
