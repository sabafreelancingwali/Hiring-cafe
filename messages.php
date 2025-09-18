<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "recruiter") {
    echo "<script>alert('Access denied!'); window.location.href='login.php';</script>";
    exit;
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $salary = $_POST['salary'];
    $location = $_POST['location'];
    $type = $_POST['job_type'];
    $recruiter_id = $_SESSION['user_id'];

    $stmt = $pdo->prepare("INSERT INTO jobs (title, description, salary, location, job_type, recruiter_id) VALUES (?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$title, $desc, $salary, $location, $type, $recruiter_id])) {
        echo "<script>alert('Job posted successfully!'); window.location.href='dashboard_recruiter.php';</script>";
        exit;
    } else {
        $message = "Error posting job.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Post Job - Hiring Cafe</title>
    <style>
        body {font-family:Arial; background:#f0f2f5; display:flex; justify-content:center; align-items:center; height:100vh;}
        .form-box {background:white; padding:30px; border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,0.2); width:400px;}
        h2 {text-align:center; color:#4a90e2;}
        input, textarea, select {width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:5px;}
        button {width:100%; background:#4a90e2; color:white; padding:10px; border:none; border-radius:5px; cursor:pointer;}
        button:hover {background:#357ABD;}
        .msg {color:red; text-align:center;}
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Post a New Job</h2>
        <form method="POST">
            <input type="text" name="title" placeholder="Job Title" required>
            <textarea name="description" placeholder="Job Description" required></textarea>
            <input type="text" name="salary" placeholder="Salary Range" required>
            <input type="text" name="location" placeholder="Location" required>
            <select name="job_type" required>
                <option value="">Select Job Type</option>
                <option value="Full-time">Full-time</option>
                <option value="Part-time">Part-time</option>
                <option value="Remote">Remote</option>
                <option value="Internship">Internship</option>
            </select>
            <button type="submit">Post Job</button>
        </form>
        <p class="msg"><?=$message?></p>
    </div>
</body>
</html>
