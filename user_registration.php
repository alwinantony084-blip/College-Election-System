<?php
// Include database connection file
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = mysqli_real_escape_string($conn, $_POST['studentID']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']); // Capture DOB
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $retypePassword = mysqli_real_escape_string($conn, $_POST['retypePassword']);

    // Check if passwords match
    if ($password !== $retypePassword) {
        echo "<script>alert('Passwords do not match! Please try again.'); window.location.href='user_registration.php';</script>";
        exit();
    }

    // Query to check if student ID exists and fetch details
    $sql = "SELECT password, dob FROM student_tbl WHERE student_id = '$student_id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Check if the password is already set
        if (!empty($row['password'])) {
            echo "<script>alert('Password already exists for this student ID. Please log in.'); window.location.href='login.php';</script>";
        } else {
            // Verify DOB
            if ($row['dob'] === $dob) {
                // Update the password
                $update_sql = "UPDATE student_tbl SET password = '$password' WHERE student_id = '$student_id'";

                if (mysqli_query($conn, $update_sql)) {
                    echo "<script>alert('Password updated successfully! You can now log in.'); window.location.href='login.php';</script>";
                } else {
                    echo "<script>alert('Error updating password. Please try again later.'); window.location.href='user_registration.php';</script>";
                }
            } else {
                echo "<script>alert('Entered date of birth is incorrect according to college details.'); window.location.href='user_registration.php';</script>";
            }
        }
    } else {
        echo "<script>alert('Student ID not found. Please contact the administrator.'); window.location.href='user_registration.php';</script>";
    }
}

// Close the database connection
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Registration</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc), url('background_image1.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }
        .registration-container {
            max-width: 500px;
            width: 100%;
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
        }
        .registration-container h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            color: #343a40;
        }
        .form-group label {
            font-weight: 600;
            color: #343a40;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 75%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }
        .btn-primary {
            background: linear-gradient(45deg, #ff416c, #ff4b2b);
            border: none;
            transition: transform 0.2s;
        }
        .btn-primary:hover {
            background: linear-gradient(45deg, #ff4b2b, #ff416c);
            transform: scale(1.03);
        }
        .btn-secondary {
            background-color: #343a40;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            background-color: #495057;
        }
    </style>
</head>
<body>

    <div class="registration-container">
        <h2>User Registration</h2>
        <form action="#" method="post" onsubmit="return validateForm()">
            <div class="form-group">
                <label for="studentID">Student ID</label>
                <input type="text" class="form-control" id="studentID" name="studentID" placeholder="Enter Student ID" required>
            </div>

            <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" class="form-control" id="dob" name="dob" placeholder="Enter Date of Birth" required>
            </div>

            <div class="form-group position-relative">
                <label for="password">Password</label>
                <input type="password" class="form-control" id="password" name="password" placeholder="Enter Password" required>
                <i class="fas fa-eye password-toggle" onclick="togglePasswordVisibility('password')"></i>
            </div>

            <div class="form-group position-relative">
                <label for="retypePassword">Retype Password</label>
                <input type="password" class="form-control" id="retypePassword" name="retypePassword" placeholder="Retype Password" required>
                <i class="fas fa-eye password-toggle" onclick="togglePasswordVisibility('retypePassword')"></i>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Create My Account</button>

            <div class="text-center mt-3">
                <button type="button" class="btn btn-secondary btn-sm" onclick="window.location.href='login.php'">Login to Vote</button>
            </div>
        </form>
    </div>

    <script>
        // Form validation function
        function validateForm() {
            const password = document.getElementById("password").value;
            const studentID = document.getElementById("studentID").value;

            // Validate Student ID length
            if (studentID.length >= 12) {
                alert("Student ID must be less than 12 digits.");
                return false;
            }

            // Validate Password
            const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/;
            if (!passwordRegex.test(password)) {
                alert("Password must be at least 8 characters long, contain at least one letter, one number, and one special character.");
                return false;
            }

            return true;
        }

        // Password visibility toggle function
        function togglePasswordVisibility(inputId) {
            const inputField = document.getElementById(inputId);
            const icon = inputField.nextElementSibling;
            if (inputField.type === "password") {
                inputField.type = "text";
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                inputField.type = "password";
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
    </script>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
