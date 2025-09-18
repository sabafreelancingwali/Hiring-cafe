<?php
include 'db.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Login first!'); window.location.href='login.php';</script>";
    exit;
}
$user_id = $_SESSION['user_id'];

// Send friend request
if (isset($_GET['add'])) {
    $fid = intval($_GET['add']);
    $pdo->prepare("INSERT INTO friends (user_id, friend_id, status) VALUES (?,?, 'pending')")
        ->execute([$user_id, $fid]);
    echo "<script>window.location.href='friends.php';</script>";
    exit;
}

// Accept friend request
if (isset($_GET['accept'])) {
    $fid = intval($_GET['accept']);
    $pdo->prepare("UPDATE friends SET status='accepted' WHERE user_id=? AND friend_id=?")
        ->execute([$fid, $user_id]);
    echo "<script>window.location.href='friends.php';</script>";
    exit;
}

// Show all users (except self)
$users = $pdo->query("SELECT id, name, role FROM users WHERE id!=$user_id")->fetchAll(PDO::FETCH_ASSOC);

// Show friend requests
$stmt = $pdo->prepare("SELECT f.id, u.name FROM friends f JOIN users u ON f.user_id=u.id WHERE f.friend_id=? AND f.status='pending'");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Show current friends
$stmt = $pdo->prepare("SELECT u.id,u.name FROM friends f JOIN users u ON (f.friend_id=u.id OR f.user_id=u.id)
    WHERE (f.user_id=? OR f.friend_id=?) AND f.status='accepted' AND u.id!=?");
$stmt->execute([$user_id,$user_id,$user_id]);
$friends = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Friends - Hiring Cafe</title>
    <style>
        body {font-family:Arial; margin:20px;}
        h2 {color:#4a90e2;}
        .user-box {background:#f9f9f9; padding:10px; margin:5px; border-radius:5px;}
        a.btn {padding:5px 10px; border-radius:5px; text-decoration:none; background:#4a90e2; color:white; margin-left:10px;}
        a.btn:hover {background:#357ABD;}
    </style>
</head>
<body>
    <h2>Friend Requests</h2>
    <?php foreach($requests as $r): ?>
        <div class="user-box">
            <?=htmlspecialchars($r['name'])?>
            <a class="btn" href="friends.php?accept=<?=$r['id']?>">Accept</a>
        </div>
    <?php endforeach; ?>
    
    <h2>Your Friends</h2>
    <?php foreach($friends as $f): ?>
        <div class="user-box">
            <?=htmlspecialchars($f['name'])?> 
            <a class="btn" href="messages.php?chat_with=<?=$f['id']?>">Chat</a>
        </div>
    <?php endforeach; ?>
    
    <h2>All Users</h2>
    <?php foreach($users as $u): ?>
        <div class="user-box">
            <?=htmlspecialchars($u['name'])?> (<?=$u['role']?>)
            <a class="btn" href="friends.php?add=<?=$u['id']?>">Add Friend</a>
        </div>
    <?php endforeach; ?>
</body>
</html>
