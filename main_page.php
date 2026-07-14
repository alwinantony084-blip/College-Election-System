<?php
session_start();
include 'db_connection.php';

// Fetch current dates from the database
$sql = "SELECT date_type, date_value FROM important_dates WHERE date_type IN ('request', 'voting')";
$result = mysqli_query($conn, $sql);

// Initialize variables for the dates
$request_date = "";
$voting_date = "";

// Loop through the result and assign dates to variables
while ($row = mysqli_fetch_assoc($result)) {
    if ($row['date_type'] == 'request') {
        $request_date = $row['date_value'];
    } elseif ($row['date_type'] == 'voting') {
        $voting_date = $row['date_value'];
    }
}
?> 






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COLLEGE ELECTION MANAGEMENT SYSTEM</title>
    <style>
        /* Global Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f3c61;
            color: #333;
        }

        .container {
            width: 90%;
            margin: auto;
            max-width: 1200px;
        }

        /* Navbar Styling */
        .navbar {
            background-color: #ffffff;
            padding: 3px 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 10;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            transition: background-color 0.3s ease;
        }

        .logo h1 {
    font-size: 30px; /* Reduced font size */
    font-weight: bold;
    color: #1d72b8;
    margin-left: 20px;
    display: inline-block;
}

        nav {
            float: right;
        }

        .nav-links {
            list-style: none;
        }

        .nav-links li {
            display: inline-block;
            margin-left: 25px;
        }

        .nav-links li a {
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 5px;
            font-weight: bold;
            background-color: #1d72b8;
            color: #ffffff;
            transition: background-color 0.3s ease, transform 0.3s;
        }

        .nav-links li a:hover {
            background-color: #0f3c61;
            transform: scale(1.05);
        }

        /* Date Box Styling */
        .date-box {
    margin: 10px auto;
    padding: 10px 15px; /* Reduced padding */
    background: linear-gradient(135deg, #1d72b8, #0f3c61);
    color: #ffffff;
    text-align: center;
    border-radius: 8px; /* Slightly smaller border radius */
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.2);
    max-width: 300px; /* Reduced max-width */
    font-family: 'Poppins', sans-serif;
    position: relative;
    overflow: hidden;
}

.date-box::before {
    content: "";
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle at center, rgba(255, 255, 255, 0.15), rgba(255, 255, 255, 0));
    z-index: 0;
    animation: animateGlow 6s infinite;
}

@keyframes animateGlow {
    0% {
        transform: scale(1);
        opacity: 0.4;
    }
    50% {
        transform: scale(1.3);
        opacity: 0.6;
    }
    100% {
        transform: scale(1);
        opacity: 0.4;
    }
}

.date-box h3 {
    font-size: 18px; /* Reduced font size */
    font-weight: 600;
    margin-bottom: 8px;
    z-index: 1;
    position: relative;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
}

.date-box p {
    font-size: 14px; /* Reduced font size */
    margin: 5px 0;
    z-index: 1;
    position: relative;
    font-weight: 400;
    text-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
}

.date-box span {
    font-weight: 600;
    color: #ffdd57;
}





        /* Slider and Features Section (as before) */
        .slider-container {
            width: 80%;
            margin: 200px auto 0; /* Adjusted for navbar and date-box */
            position: relative;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.25);
            border-radius: 12px;
            overflow: hidden;
        }

        .slider {
            display: flex;
            animation: slide 15s infinite;
        }

        .slide {
            min-width: 100%;
            transition: opacity 1.5s ease-in-out;
        }

        .slide img {
            width: 100%;
            border-radius: 12px;
            object-fit: cover;
        }

        @keyframes slide {
            0% { transform: translateX(0); }
            25% { transform: translateX(-100%); }
            50% { transform: translateX(-200%); }
            75% { transform: translateX(-300%); }
            100% { transform: translateX(0); }
        }

        .features-section {
            padding: 80px 0;
            background-color: #f7f9fc;
            text-align: center;
        }
 .features-section h2 {
            font-size: 36px;
            margin-bottom: 40px;
            color: #1d72b8;
        }

        .feature {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 50px;
            gap: 20px;
        }

        .feature-text {
            width: 45%;
            text-align: left;
        }

        .feature-text h3 {
            font-size: 24px;
            color: #1d72b8;
            margin-bottom: 20px;
        }

        .feature-text p {
            font-size: 16px;
            line-height: 1.6;
            color: #555;
        }

        .feature-image {
            width: 45%;
            text-align: center;
        }

        .feature-image img {
            width: 100%;
            border-radius: 12px;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.15);
        }



        .footer {
            background-color: #0f3c61;
            padding: 20px;
            text-align: center;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container">
            <div class="logo">
                <h1>COLLEGE ELECTION MANAGEMENT SYSTEM</h1>
            </div>
            <nav>
                <ul class="nav-links">
                    <li><a href="election_details.php">Election Details</a></li>
                    <li><a href="login.php">Login</a></li>
                </ul>
            </nav>
        </div>
        <div class="date-box">
        <h3>Election Dates</h3>
        <p><strong>Request as Candidate:</strong> <span><?= $request_date ? $request_date : 'Not Set' ?></span></p>
        <p><strong>Voting Date:</strong> <span><?= $voting_date ? $voting_date : 'Not Set' ?></span></p>
    </div> 
    </header>


    <!-- Slider -->
    <div class="slider-container">
        <div class="slider">
            <div class="slide">
                <img src="j.jpeg" alt="Slide 1">
            </div>
            <div class="slide">
                <img src="l.png" alt="Slide 2">
            </div>
            <div class="slide">
                <img src="y.webp" alt="Slide 3">
            </div>
            <div class="slide">
                <img src="d.webp" alt="Slide 4">
            </div>
            <div class="slide">
                <img src="i.webp" alt="Slide 5">
            </div>
        </div>
    </div>

 <!-- Features Section -->
    <section id="features" class="features-section">
        <div class="container">
            <h2>Key Features</h2>
            <div class="feature">
                <div class="feature-text">
                    <h3>Collect Votes Quickly</h3>
                    <p>Our platform ensures fast vote collection with minimal delays, handling large volumes of votes quickly.</p>
                </div>
                <div class="feature-image">
                    <img src="feature-collect.webp" alt="Collect Votes Quickly">
                </div>
            </div>
            <div class="feature">
                <div class="feature-image">
                    <img src="feature-secure.webp" alt="Efficient and Secure Voting">
                </div>
                <div class="feature-text">
                    <h3>Efficient and Secure</h3>
                    <p>We offer a secure and efficient voting system with encryption and secure servers, ensuring your votes are safe.</p>
                </div>
            </div>
            <div class="feature">
                <div class="feature-text">
                    <h3>Seamless Integration</h3>
                    <p>Our system integrates smoothly with your existing tools for easier management and result analysis.</p>
                </div>
                <div class="feature-image">
                    <img src="feature-integrations.webp" alt="Seamless Integration">
                </div>
            </div>
        </div>
    </section>


    <footer class="footer">
        <div class="container">
            <p> 2025 Online College Election Management System</p>
        </div>
    </footer>

   

</body>
</html>
