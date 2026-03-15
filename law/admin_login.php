<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header("Location: admin_panel.php");
    exit;
}
$error = isset($_GET['err']) ? $_GET['err'] : '';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Admin Login</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
        box-shadow: 0 25px 50px rgba(0,0,0,0.6);
        color:#fff;
    }

    .admin-card h2{
        text-align:center;
        font-size:28px;
        letter-spacing:1px;
        margin-bottom:8px;
    }

    .admin-card .sub{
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

    .btn-login{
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

    .btn-login:hover{
        transform: translateY(-2px);
        box-shadow:0 12px 25px rgba(0,0,0,0.5);
    }

    .err{
        background: rgba(255,0,0,0.15);
        color:#ffb3b3;
        padding:10px;
        border-radius:10px;
        font-size:14px;
        margin-bottom:15px;
        text-align:center;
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
    <h2>Admin Login</h2>
    <div class="sub">Authorized Personnel Only</div>

    <?php if($error): ?>
        <div class="err"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="post" action="admin_auth.php">
        <div class="form-group">
            <input type="email" name="email" placeholder="Admin Email" required>
        </div>

        <div class="form-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" class="btn-login">Login</button>

        <div class="footer-links">
            <a href="admin_forgot.php">Forgot Password?</a>
        </div>
    </form>
</div>

</body>
</html>
