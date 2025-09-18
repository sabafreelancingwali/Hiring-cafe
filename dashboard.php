<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first.'); window.location.href='login.php';</script>";
    exit;
}
$role = $_SESSION['role'];
if ($role === "recruiter") {
    echo "<script>window.location.href='dashboard_recruiter.php';</script>";
    exit;
} else {
    echo "<script>window.location.href='dashboard_candidate.php';</script>";
    exit;
}
?>
