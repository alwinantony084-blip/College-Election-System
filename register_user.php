<?php
// Start session
session_start();

// Include the database connection file
include('db_connection.php'); // Assuming you have a separate file for DB connection

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize the form input
    $studentID = mysqli_real_escape_string($conn, $_POST['studentID']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $retypePassword = mysqli_real_escape_string($conn, $_POST['retypePassword']);
    $firstName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $lastName = mysqli_real_escape_string($conn, $_POST['lastName']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $fieldOfStudy = mysqli_real_escape_string($conn, $_POST['fieldOfStudy']);
    $yearOfStudy = mysqli_real_escape_string($conn, $_POST['yearOfStudy']);

    // Validate password match
    if ($password !== $retypePassword) {
        $_SESSION['register_error'] = 'Passwords do not match!';
        header('Location: user_registration.php');
        exit();
    }

    // Prepare the SQL query to insert user data
    $sql = "INSERT INTO student_tbl (student_id, password, firstname, lastname, gender,dob, field_of_study, year_of_study) 
            VALUES ('$studentID', '$password', '$firstName', '$lastName', '$gender','$dob', '$fieldOfStudy', '$yearOfStudy')";

    // Execute the query
    if (mysqli_query($conn, $sql)) {
        // If registration is successful, redirect to login page or success page
        $_SESSION['register_success'] = 'Registration successful! You can now log in.';
        header('Location: user_login.php');
        exit();
    } else {
        // If there's an error, redirect back to registration page with error message
        $_SESSION['register_error'] = 'Error: ' . mysqli_error($conn);
        header('Location: user_registration.php');
        exit();
    }
} else {
    // If the form is not submitted properly, redirect back to the registration page
    header('Location: user_registration.php');
    exit();
}
?>
