<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanks for Voting</title>

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f0f8ff;
            font-family: 'Poppins', sans-serif;
            background-image: url('background_image2.jpg'); /* Your background image here */
            background-size: cover;
            background-position: center;
        }

        .thanks-container {
            text-align: center;
            background: rgba(255, 255, 255, 0.8);
            padding: 50px;
            border-radius: 10px;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.2);
        }

        .thanks-container img {
            width: 150px;
            margin-bottom: 20px;
        }

        .thanks-container h1 {
            font-size: 48px;
            color: #28a745;
            font-weight: bold;
        }

        .thanks-container p {
            font-size: 20px;
            color: #555;
            margin-bottom: 30px;
        }

        .OK-btn {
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

        .OK-btn:hover {
            background-color: #dc3545;
        }
    </style>
</head>
<body>

    <div class="thanks-container">
        <img src="IMG\thank_you_icon.png.webp" alt="Thank You"> <!-- Your thanks icon image -->
        <h1>Thanks for Voting!</h1>
        <p>Your vote has been successfully recorded. We appreciate your participation!</p>
        <a href="user_dashboard.php" class="OK-btn">OK</a>
    </div>

</body>
</html>
