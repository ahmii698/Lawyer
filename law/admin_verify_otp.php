<?php
session_start();

if($_SERVER['REQUEST_METHOD']=="POST"){
    $otp = $_POST['otp'];

    if(
        isset($_SESSION['admin_otp']) &&
        $_SESSION['admin_otp'] == $otp &&
        (time() - $_SESSION['admin_otp_time']) <= 300
    ){
        header("Location: admin_reset_password.php");
        exit;
    } else {
        $error = "Invalid or expired OTP";
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin OTP Verification</title>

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

    .otp-card{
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

    .otp-card h2{
        font-size:26px;
        letter-spacing:1px;
        margin-bottom:12px;
    }

    .otp-card p{
        font-size:13px;
        color:#d1c7b7;
        margin-bottom:20px;
    }

    .error{
        background: rgba(255,0,0,0.15);
        color:#ffb3b3;
        padding:10px;
        border-radius:10px;
        font-size:14px;
        margin-bottom:15px;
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
        text-align:center;
        letter-spacing:2px;
    }

    .form-group input:focus{
        box-shadow:0 0 0 2px #caa24d;
    }

    .btn-verify{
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

    .btn-verify:hover{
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

<div class="otp-card">
    <h2>Enter OTP</h2>
    <p>Enter the OTP sent to your admin email (Valid for 5 minutes)</p>

    <?php if(!empty($error)): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <input type="text" name="otp" placeholder="6-digit OTP" maxlength="6" required>
        </div>

        <button type="submit" class="btn-verify">Verify OTP</button>
    </form>

    <div class="footer-links">
        <a href="admin_forgot.php">Resend OTP / Back</a>
    </div>
</div>

</body>
</html>
