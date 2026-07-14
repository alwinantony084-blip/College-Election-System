<?php
session_start();
include 'db_connection.php';

// Ensure the user is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Log the login activity
$log_sql = "INSERT INTO login_log_tbl (student_id) VALUES ('$student_id')";
mysqli_query($conn, $log_sql);

// Check if the user has already voted
$check_vote_sql = "SELECT COUNT(*) as total_votes FROM votes_tbl WHERE student_id = '$student_id'";
$vote_result = mysqli_query($conn, $check_vote_sql);
$vote_data = mysqli_fetch_assoc($vote_result);

$hasVoted = $vote_data['total_votes'] > 0;

// Fetch voting date from important_dates_tbl
$voting_date_sql = "SELECT date_value FROM important_dates WHERE date_type = 'voting'";
$voting_date_result = mysqli_query($conn, $voting_date_sql);
$voting_date_row = mysqli_fetch_assoc($voting_date_result);

$current_date = date("Y-m-d");
$voting_date = $voting_date_row['date_value'];

// Determine voting status based on the date
if ($voting_date < $current_date) {
    $voting_status = "closed"; // Voting has closed
} elseif ($voting_date > $current_date) {
    $voting_status = "not_started"; // Voting has not started
} else {
    $voting_status = "open"; // Voting is open
}

// Fetch accepted candidates grouped by positions
$query = "
    SELECT 
        c.candidate_id, 
        c.position_name, 
        c.status, 
        s.firstname, 
        s.lastname, 
        s.field_of_study, 
        s.year_of_study, 
        s.image 
    FROM candidate_tbl c 
    JOIN student_tbl s ON c.student_id = s.student_id 
    WHERE c.status = 'accepted' 
    ORDER BY c.position_name;
";

$result = mysqli_query($conn, $query);

// Organize candidates by positions
$candidates = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $candidates[$row['position_name']][] = $row;
    }
} else {
    die("Database Error: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vote for Candidates</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f3f4f6;
            font-family: 'Poppins', sans-serif;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            margin: 30px auto;
            background-color: #ffffff;
            border-radius: 15px;
            box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.15);
            padding: 30px;
            width: 90%;
            max-width: 1200px;
        }

        h1 {
            color: #155a8a;
            font-weight: bold;
            text-align: center;
            margin-bottom: 25px;
        }

        .table thead {
            background-color: #155a8a;
            color: #fff;
            font-size: 1rem;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9fbfd;
        }

        .candidate-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .candidate-image:hover {
            transform: scale(1.09);
        }

        .position-title {
            font-size: 20px;
            font-weight: bold;
            color: #333;
            margin: 20px 0 10px;
        }

        .confirm-btn {
            background-color: #4CAF50;
            color: #fff;
            border-radius: 50px;
            font-weight: bold;
            padding: 12px 30px;
            display: block;
            margin: 30px auto 0;
            transition: background-color 0.3s ease;
            font-size: 1.1em;
        }

        .confirm-btn:hover {
            background-color: #45a049;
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

        .action-buttons .logout {
            background: #dc3545;
            color: white;
        }

        .action-buttons .logout:hover {
            background: #a71d2a;
        }

        .status-message {
            color: #d9534f;
            font-size: 1.2em;
            text-align: center;
            margin-top: 20px;
        }

        .status-message.open {
            color: #5bc0de;
        }

        .status-message.closed {
            color: #d9534f;
        }

        .status-message.not_started {
            color: #f0ad4e;
        }

        .candidate-card {
            display: inline-block;
            cursor: pointer;
            position: relative;
            width: 100%;
            height: 100%;
            margin: 0;
        }

        .candidate-card input {
            position: absolute;
            opacity: 0;
            z-index: -1;
        }

        .candidate-card .card-content {
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 8px;
            text-align: center;
            transition: all 0.3s ease-in-out;
            background-color: #fff;
            color: #333;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .candidate-card input:checked + .card-content {
            border-color: #4CAF50;
            background-color: #e6f4ea;
            box-shadow: 0px 6px 12px rgba(0, 128, 0, 0.2);
            color: #4CAF50;
        }

        .candidate-card .card-content:hover {
            transform: scale(1.05);
            border-color: #4CAF50;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Vote for Candidates</h1>

        <div class="action-buttons">
            <a href="user_dashboard.php" class="back">Back</a>
            <a href="login.php" class="logout">Logout</a>
        </div>

        <!-- Voting Status Message -->
        <div class="status-message <?= $voting_status ?>">
            <?php if ($voting_status == "open"): ?>
                
            <?php elseif ($voting_status == "closed"): ?>
                Voting has been closed. You can no longer vote.
            <?php elseif ($voting_status == "not_started"): ?>
                Voting has not started yet.
            <?php endif; ?>
        </div>

        <!-- Voting Form -->
        <?php if ($voting_status == "open" && !$hasVoted): ?>
            <form action="submit_vote.php" method="POST">
                <?php if (!empty($candidates)): ?>
                    <?php foreach ($candidates as $position => $positionCandidates): ?>
                        <h2 class="position-title"><?= htmlspecialchars($position) ?></h2>
                        <table class="table table-striped table-hover">
                            <thead>
                            <tr>
                                <th>Candidate ID</th>
                                <th>Full Name</th>
                                <th>Field of Study</th>
                                <th>Year</th>
                                <th>Photo</th>
                                <th>Vote</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($positionCandidates as $candidate): ?>
                                <tr>
                                    <td><?= htmlspecialchars($candidate['candidate_id']) ?></td>
                                    <td><?= htmlspecialchars($candidate['firstname'] . ' ' . $candidate['lastname']) ?></td>
                                    <td><?= htmlspecialchars($candidate['field_of_study']) ?></td>
                                    <td><?= htmlspecialchars($candidate['year_of_study']) ?></td>
                                    <td>
                                        <?php if ($candidate['image']): ?>
                                            <?php 
                                            $imageData = base64_encode($candidate['image']);
                                            $imageSrc = "data:image/jpeg;base64," . $imageData;
                                            ?>
                                            <img src="<?= $imageSrc ?>" alt="Candidate Image" class="candidate-image">
                                        <?php else: ?>
                                            <span>No Image</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <label class="candidate-card">
                                            <input 
                                                type="radio" 
                                                name="vote[<?= htmlspecialchars($position) ?>]" 
                                                value="<?= htmlspecialchars($candidate['candidate_id']) ?>" 
                                                required>
                                            <div class="card-content">
                                                <span>Select</span>
                                            </div>
                                        </label>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endforeach; ?>
                    <button type="submit" class="btn confirm-btn">Confirm</button>
                <?php else: ?>
                    <p class="text-center">No candidates available for voting at the moment.</p>
                <?php endif; ?>
            </form>
        <?php elseif ($hasVoted): ?>
            <div class="status-message">You have already voted.</div>
        <?php endif; ?>
    </div>
</body>

</html>
