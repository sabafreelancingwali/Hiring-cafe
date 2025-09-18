<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login to view jobs.'); window.location.href='login.php';</script>";
    exit;
}
$stmt = $pdo->query("SELECT jobs.*, users.name AS recruiter FROM jobs JOIN users ON jobs.recruiter_id = users.id ORDER BY jobs.created_at DESC");
$jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Available Jobs - Hiring Cafe</title>
    <style>
        body {font-family:Arial; background:#f9fbfd; margin:0;}
        header {background:#4a90e2; padding:15px; color:white; text-align:center;}
        section {padding:20px; display:grid; grid-template-columns:repeat(auto-fit, minmax(300px,1fr)); gap:20px;}
        .card {background:white; padding:20px; border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,0.1);}
        .card h3 {margin-top:0; color:#333;}
        .card p {margin:5px 0;}
        button {background:#4a90e2; color:white; border:none; padding:10px; border-radius:5px; cursor:pointer;}
        button:hover {background:#357ABD;}
    </style>
</head>
<body>
    <header>
        <h1>Available Jobs</h1>
    </header>
    <section>
        <?php foreach ($jobs as $job): ?>
            <div class="card">
                <h3><?=htmlspecialchars($job['title'])?></h3>
                <p><b>Company:</b> <?=htmlspecialchars($job['recruiter'])?></p>
                <p><b>Location:</b> <?=htmlspecialchars($job['location'])?></p>
                <p><b>Salary:</b> <?=htmlspecialchars($job['salary'])?></p>
                <p><b>Type:</b> <?=htmlspecialchars($job['job_type'])?></p>
                <p><?=nl2br(htmlspecialchars($job['description']))?></p>
                <?php if ($_SESSION['role'] === "candidate"): ?>
                    <form method="POST" action="apply.php">
                        <input type="hidden" name="job_id" value="<?=$job['id']?>">
                        <button type="submit">Apply Now</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </section>
</body>
</html>
