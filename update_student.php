<?php
// Include database connection
include('db_connection.php');

// Check if the student_id is provided
if (isset($_GET['student_id'])) {
    $student_id = $_GET['student_id'];

    // Fetch the student's current data
    $sql = "SELECT * FROM student_tbl WHERE student_id = '$student_id'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $student = mysqli_fetch_assoc($result);
    } else {
        echo "Student not found.";
        exit;
    }
} else {
    echo "No student ID provided.";
    exit;
}

// Check if the form is submitted to update the student
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $year_of_study = $_POST['year_of_study'];
    $field_of_study = $_POST['field_of_study'];
    $cgpa = $_POST['cgpa'];
    $supply = $_POST['supply'];

    // Update the student's data in the database
    $update_sql = "
        UPDATE student_tbl
        SET firstname = '$firstname', lastname = '$lastname', gender = '$gender', dob = '$dob', 
            year_of_study = '$year_of_study', field_of_study = '$field_of_study', cgpa= '$cgpa',supply = '$supply'
        WHERE student_id = '$student_id'
    ";

    if (mysqli_query($conn, $update_sql)) {
        // Redirect to the student list page after update
        header("Location: view_students.php");
        exit;
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: url('background_image1.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            padding: 30px;
            max-width: 600px;
            margin: 80px auto;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            font-weight: bold;
            color: #333;
            margin-bottom: 30px;
        }

        .form-group label {
            font-weight: 600;
            color: #555;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            margin-bottom: 20px;
            width: 100%;
        }

        .form-control:focus {
            outline: none;
            border-color: #3388ff;
            box-shadow: 0 0 8px rgba(51, 136, 255, 0.3);
        }

        .btn-primary {
            background-color: #3388ff;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            width: 100%;
            transition: background 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2872cc;
        }

        .btn-secondary {
            background-color: #dc3545;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            color: white;
            font-size: 14px;
            cursor: pointer;
            width: 80%;
            margin-top: 10px;
            transition: background-color 0.3s ease;
            display: block;
            margin: 10px auto;
        }

        .btn-secondary:hover {
            background-color: #c82333;
        }

    </style>
</head>
<body>

<div class="container">
    <h2>Update Student</h2>
    <form action="" method="POST">
        <div class="form-group">
            <label for="firstname">First Name</label>
            <input type="text" class="form-control" id="firstname" name="firstname" value="<?php echo $student['firstname']; ?>" required>
        </div>

        <div class="form-group">
            <label for="lastname">Last Name</label>
            <input type="text" class="form-control" id="lastname" name="lastname" value="<?php echo $student['lastname']; ?>" required>
        </div>

        <div class="form-group">
            <label for="gender">Gender</label>
            <select class="form-control" id="gender" name="gender" required>
                <option value="Male" <?php if($student['gender'] == 'Male') echo 'selected'; ?>>MALE</option>
                <option value="Female" <?php if($student['gender'] == 'Female') echo 'selected'; ?>>FEMALE</option>
            </select>
        </div>

        <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input type="date" class="form-control" id="dob" name="dob" value="<?php echo $student['dob']; ?>" required>
        </div>

        <div class="form-group">
            <label for="year_of_study">Year of Study</label>
            <input type="text" class="form-control" id="year_of_study" name="year_of_study" value="<?php echo $student['year_of_study']; ?>" required>
        </div>

        <div class="form-group">
            <label for="field_of_study">Field of Study</label>
            <input type="text" class="form-control" id="field_of_study" name="field_of_study" value="<?php echo $student['field_of_study']; ?>" required>
        </div>

        <div class="form-group">
            <label for="cgpa">Latest CGPA</label>
            <input type="number" step="0.01" class="form-control" id="cgpa" name="cgpa" value="<?php echo $student['cgpa']; ?>" required>
        </div>

        <div class="form-group">
            <label for="supply">Supply</label>
            <input type="text" class="form-control" id="supply" name="supply" value="<?php echo $student['supply']; ?>" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">UPDATE STUDENT</button>
        <button type="button" class="btn btn-secondary" onclick="window.location.href='view_students.php'">CLOSE</button>
    </form>
</div>

</body>
</html>


<?php
// Close the database connection
mysqli_close($conn);
?>
