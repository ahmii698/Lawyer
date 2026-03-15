<?php session_start(); ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Admin Forgot Password</title>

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

    .admin-card{
        width:100%;
        max-width:380px;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(15px);
        border-radius:18px;
        padding:35px 30px;
        box-shadow:0 25px 50px rgba(0,0,0,0.6);
        color:#fff;
    }

    .admin-card h2{
        text-align:center;
        font-size:26px;
        letter-spacing:1px;
        margin-bottom:8px;
    }

    .admin-card p{
        text-align:center;
        font-size:13px;
        color:#d1c7b7;
        margin-bottom:25px;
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
        margin-top:18px;
        text-align:center;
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

<div class="admin-card">
    <h2>Forgot Password</h2>
    <p>Enter admin email to receive OTP</p>

    <form method="post" action="admin_send_otp.php">
        <div class="form-group">
            <input type="email" name="email" placeholder="Admin Email" required>
        </div>

        <button type="submit" class="btn-submit">Send OTP</button>
    </form>

    <div class="footer-links">
        <a href="admin_login.php">Back to Login</a>
    </div>
</div>

</body>
</html>
