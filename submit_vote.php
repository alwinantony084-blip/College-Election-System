<?php
session_start();
include 'db_connection.php';

// Check if the user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$voted = false; // To track if the vote has been recorded

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['vote'])) {
    $votes = $_POST['vote'];

    // Insert votes into the database
    foreach ($votes as $position => $candidate_id) {
        $query = "INSERT INTO votes_tbl (student_id, position_name, candidate_id, vote_date) 
                  VALUES ('$student_id', '$position', '$candidate_id', NOW())";
        mysqli_query($conn, $query);
    }

    // Set flag to true to display the "Thank You" page
    $voted = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote Submission</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 0;
        }

        .thanks-container, .error-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
            background-image: url('background_image2.jpg'); /* Your background image */
            background-size: cover;
            background-position: center;
        }

        .thanks-box, .error-box {
            background: rgba(255, 255, 255, 0.8);
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.2);
        }

        .thanks-box img, .error-box img {
            width: 150px;
            margin-bottom: 20px;
        }

        .thanks-box h1, .error-box h1 {
            font-size: 48px;
            color: #28a745;
            font-weight: bold;
        }

        .thanks-box p, .error-box p {
            font-size: 20px;
            color: #555;
            margin-bottom: 30px;
        }

        .OK-btn {
            background-color: #007bff;
            color: white;
            padding: 15px 30px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .OK-btn:hover {
            background-color: #0056b3;
        }

        .error-box h1 {
            color: #dc3545;
        }

        .error-box p {
            color: #000;
        }

        .confirm-container {
            margin: 50px auto;
            text-align: center;
            padding: 30px;
        }

        .confirm-container h1 {
            color: #333;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .confirm-btn {
            background-color: #28a745;
            color: white;
            font-size: 20px;
            font-weight: bold;
            padding: 10px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .confirm-btn:hover {
            background-color: #218838;
        }

        .error-btn {
            background-color: #dc3545;
            color: white;
            padding: 15px 30px;
            font-size: 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .error-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <?php if ($voted): ?>
        <!-- Thank You Page -->
        <div class="thanks-container">
            <div class="thanks-box">
                <img src="IMG/thank_you_icon.png.webp" alt="Thank You">
                <h1>Thanks for Voting!</h1>
                <p>Your vote has been successfully recorded. We appreciate your participation!</p>
                <a href="user_dashboard.php" class="OK-btn">OK</a>
            </div>
        </div>
    <?php else: ?>
        <!-- Error Page -->
        <div class="error-container">
            <div class="error-box">
                <img src="IMG/error_icon.png" alt="Error">
                <h1>Error!</h1>
                <p>No vote data was submitted. Please go back and try again.</p>
                <a href="vote.php" class="error-btn">Back to Voting</a>
            </div>
        </div>
    <?php endif; ?>
</body>
</html>
