<?php
// Include database connection
include 'db_connection.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $candidate_id = mysqli_real_escape_string($conn, $_POST['candidate_id']);

    if (isset($_POST['accept'])) {
        // Update candidate status to 'accepted'
        $sql = "UPDATE candidate_tbl SET status = 'accepted' WHERE candidate_id = '$candidate_id'";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Candidate accepted successfully.'); window.location.href='pending_candidates.php';</script>";
        } else {
            echo "<script>alert('Error accepting candidate.'); window.location.href='pending_candidates.php';</script>";
        }
    } elseif (isset($_POST['reject'])) {
        // Delete candidate from the table
        $sql = "DELETE FROM candidate_tbl WHERE candidate_id = '$candidate_id'";
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Candidate rejected successfully.'); window.location.href='pending_candidates.php';</script>";
        } else {
            echo "<script>alert('Error rejecting candidate.'); window.location.href='pending_candidates.php';</script>";
        }
    }
}

mysqli_close($conn);
?>
