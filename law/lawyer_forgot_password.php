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

    $sql = "SELECT * FROM lawyers WHERE email='$email'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) == 1) {

        // Generate OTP
        $otp = rand(100000, 999999);

        $_SESSION['lawyer_reset_email'] = $email;
        $_SESSION['lawyer_reset_otp'] = $otp;

        // SEND EMAIL
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = "smtp.gmail.com";
            $mail->SMTPAuth = true;
            $mail->Username   = 'xahmedmalik30600@gmail.com'; 
            $mail->Password = "tentqmoojbfhqwku";  
            $mail->SMTPSecure = "tls";
            $mail->Port = 587;

            $mail->setFrom("yourgmail@gmail.com", "Lawyer Password Reset");
            $mail->addAddress($email);

            $mail->Subject = "Your Lawyer Account Password Reset Code";
            $mail->Body = "Your OTP is: $otp";

            $mail->send();

            echo "<script>alert('OTP sent to your email'); window.location='lawyer_verify_otp.php';</script>";

        } catch (Exception $e) {
            echo "Error sending email!";
        }

    } else {
        echo "<script>alert('Email not found');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Lawyer Forgot Password</title>

<style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body{
        min-height:100vh;
        background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
        display:flex;
        align-items:center;
        justify-content:center;
    }

    .reset-card{
        width:100%;
        max-width:420px;
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(12px);
        border-radius:16px;
        padding:35px;
        box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        color:#fff;
    }

    .reset-card h2{
        text-align:center;
        margin-bottom:10px;
        font-size:26px;
        letter-spacing:1px;
    }

    .reset-card p{
        text-align:center;
        font-size:14px;
        color:#dcdcdc;
        margin-bottom:25px;
    }

    .form-group{
        margin-bottom:18px;
    }

    .form-group label{
        display:block;
        margin-bottom:6px;
        font-size:14px;
    }

    .form-group input{
        width:100%;
        padding:12px 14px;
        border-radius:10px;
        border:none;
        outline:none;
        font-size:15px;
        background: rgba(255,255,255,0.9);
    }

    .form-group input:focus{
        box-shadow:0 0 0 2px #00c6ff;
    }

    .btn-submit{
        width:100%;
        padding:12px;
        border:none;
        border-radius:12px;
        font-size:16px;
        font-weight:600;
        cursor:pointer;
        background: linear-gradient(to right, #00c6ff, #0072ff);
        color:#fff;
        transition:0.3s ease;
    }

    .btn-submit:hover{
        transform: translateY(-2px);
        box-shadow:0 10px 20px rgba(0,0,0,0.3);
    }

    .footer-text{
        margin-top:18px;
        text-align:center;
        font-size:13px;
        color:#ccc;
    }

    .footer-text a{
        color:#00c6ff;
        text-decoration:none;
    }
</style>
</head>

<body>

<div class="reset-card">
    <h2>Forgot Password</h2>
    <p>Enter your registered lawyer email to receive OTP</p>

    <form method="POST">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="lawyer@example.com" required>
        </div>

        <button type="submit" class="btn-submit">Send OTP</button>
    </form>

    <div class="footer-text">
        Back to <a href="index.php">Login</a>
    </div>
</div>

</body>
</html>

