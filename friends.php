<?php
include 'db.php';
$jobs = $pdo->query("SELECT j.*, u.company_name FROM jobs j JOIN users u ON j.recruiter_id=u.id ORDER BY j.created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
$candidates = $pdo->query("SELECT * FROM users WHERE role='candidate' ORDER BY created_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Hiring Cafe</title>
    <style>
        body {font-family: Arial, sans-serif; margin:0; padding:0; background:#f9f9f9;}
        header {background:#4a90e2; color:white; padding:20px; text-align:center;}
        nav {background:#333; padding:10px; text-align:center;}
        nav a {color:white; margin:0 15px; text-decoration:none; font-weight:bold;}
        .container {display:grid; grid-template-columns:1fr 1fr; gap:20px; padding:20px;}
        .card {background:white; padding:15px; border-radius:10px; box-shadow:0 2px 5px rgba(0,0,0,0.1);}
        h2 {color:#4a90e2;}
        .btn {background:#4a90e2; color:white; padding:10px 15px; border:none; border-radius:5px; cursor:pointer;}
        .btn:hover {background:#357ABD;}
    </style>
    <script>
        function redirect(page){ window.location.href = page; }
    </script>
</head>
<body>
    <header><h1>Hiring.Cafe</h1><p>Find Jobs & Hire Talent Instantly</p></header>
    <nav>
        <a href="javascript:redirect('signup.php')">Sign Up</a>
        <a href="javascript:redirect('login.php')">Login</a>
        <a href="javascript:redirect('jobs.php')">Jobs</a>
        <a href="javascript:redirect('candidates.php')">Candidates</a>
    </nav>
    <div class="container">
        <div class="card">
            <h2>Latest Jobs</h2>
            <?php foreach($jobs as $job): ?>
                <p><b><?=htmlspecialchars($job['title'])?></b> at <?=htmlspecialchars($job['company_name'])?><br>
                <?=htmlspecialchars($job['location'])?> | <?=htmlspecialchars($job['job_type'])?></p>
            <?php endforeach; ?>
        </div>
        <div class="card">
            <h2>Top Candidates</h2>
            <?php foreach($candidates as $c): ?>
                <p><b><?=htmlspecialchars($c['name'])?></b><br>Skills: <?=htmlspecialchars($c['skills'])?></p>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
