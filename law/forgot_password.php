<?php
session_start();
include "conn.php";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];

    $sql = "SELECT * FROM clients WHERE email='$email'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) == 1) {

        $otp = rand(100000, 999999);
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_otp'] = $otp;

        // Send OTP
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;
            $mail->Username   = 'xahmedmalik30600@gmail.com'; 
            $mail->Password = "tentqmoojbfhqwku";  
            $mail->SMTPSecure = "tls";
            $mail->Port = 587;

            $mail->setFrom("yourgmail@gmail.com", "Password Reset");
            $mail->addAddress($email);

            $mail->Subject = "Your Password Reset Code";
            $mail->Body = "Your OTP is: $otp";

            $mail->send();

            echo "<script>alert('OTP sent to your email'); window.location='verify_otp.php';</script>";

        } catch (Exception $e) {
            echo "Error: {$mail->ErrorInfo}";
        }

    } else {
        echo "<script>alert('Email not found!'); window.location='forgot_password.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body{
        min-height:100vh;
        background: linear-gradient(135deg, #141e30, #243b55);
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .reset-card{
        width:100%;
        max-width:420px;
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(14px);
        border-radius:18px;
        padding:35px;
        box-shadow: 0 25px 45px rgba(0,0,0,0.45);
        color:#fff;
    }

    .reset-card h2{
        text-align:center;
        font-size:26px;
        margin-bottom:8px;
        letter-spacing:0.5px;
    }

    .reset-card p{
        text-align:center;
        font-size:14px;
        color:#e0e0e0;
        margin-bottom:25px;
    }

    .form-group{
        margin-bottom:20px;
    }

    .form-group label{
        display:block;
        font-size:14px;
        margin-bottom:6px;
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
        box-shadow:0 0 0 2px #4facfe;
    }

    .btn-submit{
        width:100%;
        padding:13px;
        border:none;
        border-radius:14px;
        font-size:16px;
        font-weight:600;
        cursor:pointer;
        background: linear-gradient(to right, #4facfe, #00f2fe);
        color:#003;
        transition:0.3s ease;
    }

    .btn-submit:hover{
        transform: translateY(-2px);
        box-shadow:0 12px 25px rgba(0,0,0,0.35);
    }

    .footer-text{
        margin-top:20px;
        text-align:center;
        font-size:13px;
        color:#ccc;
    }

    .footer-text a{
        color:#4facfe;
        text-decoration:none;
        font-weight:500;
    }

    .footer-text a:hover{
        text-decoration:underline;
    }
</style>
</head>

<body>

<div class="reset-card">
    <h2>Forgot Password</h2>
    <p>Enter your registered email to receive OTP</p>

    <form method="POST">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="user@example.com" required>
        </div>

        <button type="submit" class="btn-submit">Send OTP</button>
    </form>

    <div class="footer-text">
        Back to <a href="login.php">Login</a>
    </div>
</div>

</body>
</html>
