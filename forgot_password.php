<?php
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = mysqli_real_escape_string($conn, $_POST['studentID']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']); // Date of Birth
    $password = mysqli_real_escape_string($conn, $_POST['newPassword']);
    $retypePassword = mysqli_real_escape_string($conn, $_POST['confirmPassword']);

    // Check if passwords match
    if ($password !== $retypePassword) {
        echo "<script>alert('Passwords do not match! Please try again.'); window.location.href='forgot_password.php';</script>";
        exit();
    }

    // Check if Student ID and DOB match in the database
    $sql = "SELECT password, dob FROM student_tbl WHERE student_id = '$student_id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($row['dob'] === $dob) {
            // Update the password
            $update_sql = "UPDATE student_tbl SET password = '$password' WHERE student_id = '$student_id'";

            if (mysqli_query($conn, $update_sql)) {
                echo "<script>alert('Password updated successfully! You can now log in.'); window.location.href='login.php';</script>";
            } else {
                echo "<script>alert('Error updating password. Please try again later.'); window.location.href='forgot_password.php';</script>";
            }
        } else {
            echo "<script>alert('Entered Date of Birth is incorrect.'); window.location.href='forgot_password.php';</script>";
        }
    } else {
        echo "<script>alert('Student ID not found. Please contact the administrator.'); window.location.href='forgot_password.php';</script>";
    }
}

mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc), url('background_image.webp') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #333;
        }
        .password-reset-container {
            max-width: 450px;
            background-color: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.2);
            width: 100%;
        }
        .password-reset-container h2 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: bold;
            color: #343a40;
        }
        .form-group label {
            font-weight: 600;
            color: #343a40;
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
        .form-control:focus {
            box-shadow: none;
            border-color: #4CAF50;
        }
        .input-group-append {
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="password-reset-container">
    <h2>Password Reset</h2>
    <form action="#" method="post" onsubmit="return validateForm()">
        <div class="form-group">
            <label for="studentID">Student ID</label>
            <input type="text" class="form-control" id="studentID" name="studentID" placeholder="Enter your Student ID" required>
        </div>

        <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input type="date" class="form-control" id="dob" name="dob" required>
        </div>

        <div class="form-group">
            <label for="newPassword">New Password</label>
            <div class="input-group">
                <input type="password" class="form-control" id="newPassword" name="newPassword" placeholder="Enter new password" required>
                <div class="input-group-append" onclick="togglePasswordVisibility('newPassword', this)">
                    <span class="input-group-text">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label for="confirmPassword">Confirm New Password</label>
            <div class="input-group">
                <input type="password" class="form-control" id="confirmPassword" name="confirmPassword" placeholder="Confirm new password" required>
                <div class="input-group-append" onclick="togglePasswordVisibility('confirmPassword', this)">
                    <span class="input-group-text">
                        <i class="fas fa-eye"></i>
                    </span>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">Reset Password</button>
    </form>

    <div class="text-center mt-3">
        <a href="login.php">Back to Login</a>
    </div>
</div>

<script>
    function validateForm() {
        const newPassword = document.getElementById("newPassword").value;
        const confirmPassword = document.getElementById("confirmPassword").value;

        // Password Validation
        const passwordRegex = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[@$!%*#?&])[A-Za-z\d@$!%*#?&]{8,}$/;
        if (!passwordRegex.test(newPassword)) {
            alert("Password must be at least 8 characters long, contain at least one letter, one number, and one special character.");
            return false;
        }

        if (newPassword !== confirmPassword) {
            alert("Passwords do not match. Please try again.");
            return false;
        }

        return true;
    }

    function togglePasswordVisibility(inputId, iconElement) {
        const input = document.getElementById(inputId);
        const icon = iconElement.querySelector("i");

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
