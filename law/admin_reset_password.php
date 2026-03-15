<?php
session_start();
include "conn.php";

if(!isset($_SESSION['admin_otp_email'])){
    die("Unauthorized");
}

if($_SERVER['REQUEST_METHOD']=="POST"){
    $email = $_SESSION['admin_otp_email'];
    $new = password_hash($_POST['password'], PASSWORD_DEFAULT);

    mysqli_query($conn,"
    UPDATE admin SET password='$new' WHERE email='$email'
    ");

    // clear session
    unset($_SESSION['admin_otp']);
    unset($_SESSION['admin_otp_email']);
    unset($_SESSION['admin_otp_time']);

    echo "<script>alert('Password changed successfully');window.location='admin_login.php';</script>";
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Reset Password</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body{
        min-height:100vh;
        display:flex;
        align-items:center;
        justify-content:center;
        background: linear-gradient(135deg, #1c1c1c, #2c2c2c, #3a2c14);
    }

    .reset-card{
        width:100%;
        max-width:380px;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(15px);
        border-radius:18px;
        padding:35px 30px;
        box-shadow:0 25px 50px rgba(0,0,0,0.6);
        color:#fff;
        text-align:center;
    }

    .reset-card h2{
        font-size:26px;
        letter-spacing:1px;
        margin-bottom:12px;
    }

    .reset-card p{
        font-size:13px;
        color:#d1c7b7;
        margin-bottom:20px;
    }

    .form-group{
        margin-bottom:18px;
    }

    .form-group input{
        width:100%;
        padding:13px 15px;
        border-radius:12px;
        border:none;
        outline:none;
        font-size:15px;
        background: rgba(255,255,255,0.95);
    }

    .form-group input:focus{
        box-shadow:0 0 0 2px #caa24d;
    }

    .btn-submit{
        width:100%;
        padding:13px;
        border:none;
        border-radius:14px;
        font-size:16px;
        font-weight:600;
        cursor:pointer;
        background: linear-gradient(to right, #caa24d, #8b6a2b);
        color:#1c1c1c;
        transition:0.3s ease;
    }

    .btn-submit:hover{
        transform: translateY(-2px);
        box-shadow:0 12px 25px rgba(0,0,0,0.5);
    }

    .footer-links{
        margin-top:20px;
        font-size:13px;
    }

    .footer-links a{
        color:#caa24d;
        text-decoration:none;
        font-weight:500;
    }

    .footer-links a:hover{
        text-decoration:underline;
    }
</style>
</head>

<body>

<div class="reset-card">
    <h2>Set New Password</h2>
    <p>Enter your new password for admin account</p>

    <form method="post">
        <div class="form-group">
            <input type="password" name="password" placeholder="New Password" required>
        </div>

        <button type="submit" class="btn-submit">Change Password</button>
    </form>

    <div class="footer-links">
        <a href="admin_login.php">Back to Login</a>
    </div>
</div>

</body>
</html>
