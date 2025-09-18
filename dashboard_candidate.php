<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== "candidate") {
    echo "<script>alert('Access denied!'); window.location.href='login.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Candidate Dashboard - Hiring Cafe</title>
    <style>
        body {font-family:Arial; background:#f9fbfd; margin:0;}
        header {background:#4a90e2; padding:15px; color:white; text-align:center;}
        nav {background:#fff; padding:10px; display:flex; justify-content:center; gap:20px; box-shadow:0 2px 4px rgba(0,0,0,0.1);}
        nav a {text-decoration:none; color:#4a90e2; font-weight:bold;}
        nav a:hover {color:#357ABD;}
        section {padding:20px;}
        .card {background:white; padding:20px; margin-bottom:20px; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,0.1);}
    </style>
</head>
<body>
    <header>
        <h1>Welcome Candidate 🙋</h1>
    </header>
    <nav>
        <a href="profile.php">My Profile</a>
        <a href="jobs.php">Find Jobs</a>
        <a href="messages.php">Messages</a>
        <a href="logout.php">Logout</a>
    </nav>
    <section>
        <div class="card">
            <h2>Your Candidate Dashboard</h2>
            <p>Update your profile, search jobs, and connect directly with recruiters.</p>
        </div>
    </section>
</body>
</html>
