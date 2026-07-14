<?php
session_start();
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $user_type = $_POST['user_type'];

    if ($user_type == "admin") {
        $sql = "SELECT * FROM admin WHERE name = '$username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);
            if ($password === $admin['password']) {
                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['username'] = $admin['name'];
                header("Location: dashboard_admin.php");
                exit();
            } else {
                $error = "Incorrect password for Admin.";
            }
        } else {
            $error = "Admin username not found.";
        }
    } elseif ($user_type == "student") {
        $sql = "SELECT * FROM student_tbl WHERE student_id = '$username'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $student = mysqli_fetch_assoc($result);
            if (empty($student['password'])) {
                echo "<script>
                    alert('Password not set for this Student ID. Please register your Student ID with a password.');
                    window.location.href = 'user_registration.php';
                </script>";
                exit();
            } elseif ($student['account'] === 'deactivated') {
                $error = "Your account is deactivated. Please contact the admin.";
            } elseif ($password === $student['password']) {
                $_SESSION['student_id'] = $student['student_id'];
                $_SESSION['student_name'] = $student['firstname'] . ' ' . $student['lastname'];
                header("Location: user_dashboard.php");
                exit();
            } else {
                $error = "Incorrect password for Student.";
            }
        } else {
            $error = "Student ID not found.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <!-- Include Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc), url('background_image.webp') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            color: #333;
            display: flex;
            align-items: center;
            height: 100vh;
        }
        .login-container {
            max-width: 450px;
            width: 100%;
            padding: 40px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            margin: auto;
        }
        .login-container h2 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 700;
            color: #333;
        }
        .form-group label {
            font-weight: 600;
            color: #555;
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
        .form-control {
            border: 1px solid #ddd;
            border-radius: 6px;
        }
        .text-links {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9em;
            display: none;
        }
        .text-links a {
            color: #ff416c;
            text-decoration: none;
            font-weight: 600;
            margin: 0 8px;
        }
        .text-links a:hover {
            color: #ff4b2b;
        }
        .password-group {
            position: relative;
        }
        .password-toggle {
            position: absolute;
            right: 10px;
            top: 70%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #6c757d;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h2>Login to Your Account</h2>
    <?php if (isset($error)) { echo "<div class='alert alert-danger text-center'>$error</div>"; } ?>
    <form action="" method="post">
        <div class="form-group">
            <label for="user_type">Login as</label>
            <select class="form-control" id="user_type" name="user_type" onchange="toggleLinks()" required>
                <option value="admin" selected>Admin</option>
                <option value="student">Student</option>
            </select>
        </div>
        <div class="form-group">
            <label for="username">Username or Student ID</label>
            <input type="text" class="form-control" id="username" name="username" placeholder="Enter username or Student ID" required>
        </div>
        <div class="form-group password-group">
            <label for="password">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Enter your password" required>
            <!-- Eye Icon -->
            <i class="fas fa-eye password-toggle" onclick="togglePasswordVisibility('password')"></i>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>

    <!-- Links for Register and Forgot Password, hidden for admin -->
    <div class="text-links" id="links">
        <a href="user_registration.php">Register</a> | 
        <a href="forgot_password.php">Forgot Password?</a>|
        <a href="main_page.php">Home</a>
    </div>
</div>

<script>
    // Toggle Password Visibility
    function togglePasswordVisibility(inputId) {
        const inputField = document.getElementById(inputId);
        const icon = inputField.nextElementSibling; // Gets the next sibling (icon)
        if (inputField.type === "password") {
            inputField.type = "text";
            icon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            inputField.type = "password";
            icon.classList.replace("fa-eye-slash", "fa-eye");
        }
    }

    // Toggle Links Visibility Based on User Type
    function toggleLinks() {
        const userType = document.getElementById("user_type").value;
        const links = document.getElementById("links");

        if (userType === "student") {
            links.style.display = "block";
        } else {
            links.style.display = "none";
        }
    }
    toggleLinks(); // Initialize links visibility
</script>

</body>
</html>
