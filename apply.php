<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "candidate") {
    echo "<script>alert('Access denied!'); window.location.href='login.php';</script>";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $job_id = $_POST['job_id'];
    $candidate_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO applications (job_id, candidate_id) VALUES (?, ?)");
    if ($stmt->execute([$job_id, $candidate_id])) {
        echo "<script>alert('Application submitted successfully!'); window.location.href='jobs.php';</script>";
        exit;
    } else {
        echo "<script>alert('Error applying for job.'); window.location.href='jobs.php';</script>";
    }
}
?>
