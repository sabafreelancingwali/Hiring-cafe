<?php
include 'db.php';
session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        echo "<script>alert('Login successful!'); window.location.href='dashboard.php';</script>";
        exit;
    } else {
        $message = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - Hiring Cafe</title>
    <style>
        body {font-family: Arial; background:#f0f0f0; display:flex; justify-content:center; align-items:center; height:100vh;}
        .form-box {background:white; padding:30px; border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,0.2); width:350px;}
        h2 {text-align:center; color:#4a90e2;}
        input {width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:5px;}
        button {width:100%; background:#4a90e2; color:white; padding:10px; border:none; border-radius:5px; cursor:pointer;}
        button:hover {background:#357ABD;}
        .msg {color:red; text-align:center;}
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Login</h2>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p style="text-align:center; margin-top:10px;">Don't have an account? <a href="signup.php">Sign Up</a></p>
        <p class="msg"><?=$message?></p>
    </div>
</body>
</html>
