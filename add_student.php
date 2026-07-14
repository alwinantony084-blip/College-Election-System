<?php
// Start a session (optional, if you plan to use session variables)
session_start();

// Include your database connection file
include('db_connection.php');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get the form data
    $studentID = mysqli_real_escape_string($conn, $_POST['student_id']);
    $firstName = mysqli_real_escape_string($conn, $_POST['firstname']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lastname']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $fieldOfStudy = mysqli_real_escape_string($conn, $_POST['field_of_study']);
    $yearOfStudy = mysqli_real_escape_string($conn, $_POST['year_of_study']);
    $cgpa = mysqli_real_escape_string($conn, $_POST['cgpa']);
    $supply = mysqli_real_escape_string($conn, $_POST['supply']);

    // Handle the image upload
    $image = NULL;
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        // Get image binary data
        $imageData = file_get_contents($_FILES['image']['tmp_name']);
        $image = mysqli_real_escape_string($conn, $imageData); // Escape the binary data for storage

        // Optionally, you can check the file type (e.g., JPEG, PNG) and validate the size
        $imageFileType = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        if (!in_array($imageFileType, ['jpg', 'jpeg', 'png'])) {
            echo "Only JPG, JPEG, and PNG files are allowed.";
            exit;
        }
    }

    // Set status as "unvoted" for new students
    $status = 'unvoted';

    // Prepare the SQL query to insert the data into student_tbl
    $sql = "INSERT INTO student_tbl (student_id, firstname, lastname, gender, dob, field_of_study, year_of_study, cgpa, supply, status, image)
            VALUES ('$studentID', '$firstName', '$lastName', '$gender', '$dob', '$fieldOfStudy', '$yearOfStudy', '$cgpa', '$supply', '$status', '$image')";

    // Execute the query
    if (mysqli_query($conn, $sql)) {
        // If data inserted successfully, redirect to the add_student.php page
        echo "<script>alert('Student added successfully.'); window.location.href = 'add_student.php';</script>";
    } else {
        // If there's an error, display it
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close the database connection
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Candidate</title>

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

    <style>
        /* Original Styles */
        /* Background Color for the Page */
        body {
            background-image: url('background_image1.jpg');
            background-color: #f7f9fc;
            font-family: 'Poppins', sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            padding: 20px;
            box-sizing: border-box;
        }

        /* Modal Container */
        .modal-content {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-header {
            background-color: #3498db;
            color: white;
            font-weight: bold;
            padding: 5px;
            border-radius: 8px 8px 0 0;
            text-align: center;
        }

        .modal-body label {
            font-weight: bold;
            color: #2c3e50;
        }
        .modal-body .btn-save {
            background-color: #dc3545;
            color: white;
            font-weight: bold;
            width: 30%;
            border-radius: 5px;
            padding: 10px; /* Reduced padding */
            font-size: 12px; /* Reduced font-size */
            margin-bottom: 20px;
        }

        .modal-body .btn-save:hover {
            background-color: #218838;
        }

        .modal-body .btn-close {
            background-color: #dc3545;
            color: white;
            font-weight: bold;
            width: 10%;
            border-radius: 4px;
            padding: 9px; /* Reduced padding */
            margin-right: 3%; /* Reduced font-size */
        }

        .modal-body .btn-close:hover {
            background-color: #dc3545;
        }


    </style>
</head>
<body>

    <div class="modal-content">
        <div class="modal-header">
            <h2>Add Student</h2>
        </div>
        <div class="modal-body">
            <form id="studentForm" action="#" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="studentID">Student ID</label>
                    <input type="text" class="form-control" id="studentID" name="student_id" maxlength="12" required>
                </div>
                <div class="form-group">
                    <label for="firstName">First Name</label>
                    <input type="text" class="form-control" id="firstName" name="firstname" maxlength="50" required>
                </div>
                <div class="form-group">
                    <label for="lastName">Last Name</label>
                    <input type="text" class="form-control" id="lastName" name="lastname" maxlength="50" required>
                </div>
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select class="form-control" id="gender" name="gender" required>
                        <option value="" disabled selected>Select Gender</option>
                        <option value="MALE">MALE</option>
                        <option value="FEMALE">FEMALE</option>
                        <option value="OTHER">OTHER</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="dob">Date of Birth</label>
                    <input type="date" class="form-control" id="dob" name="dob" required>
                </div>
                <div class="form-group">
                    <label for="fieldOfStudy">Department</label>
                    <select class="form-control" id="fieldOfStudy" name="field_of_study" required>
                        <option value="" disabled selected>Select Department</option>
                        <option value="BCA">BCA</option>
                        <option value="BBA">BBA</option>
                        <option value="M1C">M1C</option>
                        <option value="M2C">M2C</option>
                        <option value="M1T">M1T</option>
                        <option value="M2T">M2T</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="yearOfStudy">Batch</label>
                    <select class="form-control" id="yearOfStudy" name="year_of_study" required>
                        <option value="" disabled selected>Select Batch</option>
                    <option value="2024-2027">2024-2027</option>
                    <option value="2023-2026">2023-2026</option>
                    <option value="2022-2025">2022-2025</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="cgpa">CGPA</label>
                    <input type="number" step="0.01" class="form-control" id="cgpa" name="cgpa" min="0" max="10" required>
                </div>

                <div class="form-group">
                    <label for="gender">Supply</label>
                    <select class="form-control" id="supply" name="supply" required>
                        
                        <option value="NO">NO</option>
                        <option value="YES">YES</option>
                        
                    </select>
                <div class="form-group">
                    <label for="image">Profile Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png" required>
                </div>
                <button type="submit" class="btn btn-save">SUBMIT</button>
            </form>
        </div>
         <!-- Close Button -->
         <a href="view_students.php" class="btn btn-success">BACK</a>
        </div>
    </div>

    <script>
        // Form validation script
        document.getElementById('studentForm').addEventListener('submit', function (e) {
            const dob = new Date(document.getElementById('dob').value);
            const today = new Date();
            const age = today.getFullYear() - dob.getFullYear();

            if (age < 18) {
                alert('Student must be at least 18 years old.');
                e.preventDefault();
            }
        });
    </script>
</body>
</html>
