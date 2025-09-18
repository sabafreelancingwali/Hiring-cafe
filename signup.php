<?php
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $company = ($role === "recruiter") ? $_POST['company_name'] : null;

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, company_name) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$name, $email, $pass, $role, $company])) {
        echo "<script>alert('Signup successful! Please login.'); window.location.href='login.php';</script>";
        exit;
    } else {
        $message = "Signup failed!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - Hiring Cafe</title>
    <style>
        body {font-family: Arial; background:#eef2f3; display:flex; justify-content:center; align-items:center; height:100vh;}
        .form-box {background:white; padding:30px; border-radius:10px; box-shadow:0 3px 6px rgba(0,0,0,0.2); width:350px;}
        h2 {text-align:center; color:#4a90e2;}
        input, select {width:100%; padding:10px; margin:8px 0; border:1px solid #ccc; border-radius:5px;}
        button {width:100%; background:#4a90e2; color:white; padding:10px; border:none; border-radius:5px; cursor:pointer;}
        button:hover {background:#357ABD;}
        .msg {color:red; text-align:center;}
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Create Account</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <select name="role" id="role" onchange="toggleCompany()" required>
                <option value="">Select Role</option>
                <option value="candidate">Candidate</option>
                <option value="recruiter">Recruiter</option>
            </select>
            <div id="companyBox" style="display:none;">
                <input type="text" name="company_name" placeholder="Company Name">
            </div>
            <button type="submit">Sign Up</button>
        </form>
        <p style="text-align:center; margin-top:10px;">Already have an account? <a href="login.php">Login</a></p>
        <p class="msg"><?=$message?></p>
    </div>
    <script>
        function toggleCompany(){
            var role=document.getElementById("role").value;
            document.getElementById("companyBox").style.display=(role==="recruiter")?"block":"none";
        }
    </script>
</body>
</html>
