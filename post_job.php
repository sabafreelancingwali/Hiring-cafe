<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please login first!'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];
$message = "";

// Fetch current profile
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle update
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if ($role === "candidate") {
        $skills = $_POST['skills'];
        $video = $_POST['video_link'];

        // Resume upload
        $resume_path = $user['resume'];
        if (!empty($_FILES['resume']['name'])) {
            $targetDir = "uploads/";
            if (!is_dir($targetDir)) mkdir($targetDir);
            $resume_path = $targetDir . time() . "_" . basename($_FILES["resume"]["name"]);
            move_uploaded_file($_FILES["resume"]["tmp_name"], $resume_path);
        }

        $stmt = $pdo->prepare("UPDATE users SET skills=?, video_link=?, resume=? WHERE id=?");
        if ($stmt->execute([$skills, $video, $resume_path, $user_id])) {
            $message = "Profile updated successfully!";
        } else {
            $message = "Error updating profile!";
        }
    } else {
        $company_name = $_POST['company_name'];
        $about = $_POST['about'];

        $stmt = $pdo->prepare("UPDATE users SET company_name=?, about=? WHERE id=?");
        if ($stmt->execute([$company_name, $about, $user_id])) {
            $message = "Company profile updated!";
        } else {
            $message = "Error updating company profile!";
        }
    }
}

// Refresh user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile - Hiring Cafe</title>
    <style>
        body {font-family:Arial; background:#f9fbfd; display:flex; justify-content:center; padding:40px;}
        .box {background:white; padding:30px; border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,0.15); width:500px;}
        h2 {text-align:center; color:#4a90e2;}
        label {font-weight:bold; display:block; margin-top:10px;}
        input, textarea {width:100%; padding:10px; margin:5px 0; border:1px solid #ccc; border-radius:5px;}
        button {width:100%; background:#4a90e2; color:white; padding:10px; border:none; border-radius:5px; cursor:pointer; margin-top:15px;}
        button:hover {background:#357ABD;}
        .msg {text-align:center; color:green; margin:10px 0;}
        .resume-link {margin-top:5px; display:block;}
    </style>
</head>
<body>
    <div class="box">
        <h2>My Profile</h2>
        <form method="POST" enctype="multipart/form-data">
            <?php if ($role === "candidate"): ?>
                <label>Skills</label>
                <textarea name="skills" required><?=htmlspecialchars($user['skills'] ?? '')?></textarea>

                <label>Resume (PDF/DOC)</label>
                <input type="file" name="resume" accept=".pdf,.doc,.docx">
                <?php if (!empty($user['resume'])): ?>
                    <a class="resume-link" href="<?=htmlspecialchars($user['resume'])?>" target="_blank">View Uploaded Resume</a>
                <?php endif; ?>

                <label>Intro Video Link (YouTube)</label>
                <input type="text" name="video_link" value="<?=htmlspecialchars($user['video_link'] ?? '')?>">

            <?php else: ?>
                <label>Company Name</label>
                <input type="text" name="company_name" value="<?=htmlspecialchars($user['company_name'] ?? '')?>" required>

                <label>About Company</label>
                <textarea name="about"><?=htmlspecialchars($user['about'] ?? '')?></textarea>
            <?php endif; ?>

            <button type="submit">Update Profile</button>
        </form>
        <p class="msg"><?=$message?></p>
    </div>
</body>
</html>
