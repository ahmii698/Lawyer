<?php
session_start();
include "conn.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$email = $_POST['email'] ?? '';

$res = mysqli_query($conn,"SELECT * FROM admin WHERE email='$email'");
if(mysqli_num_rows($res)!=1){
    die("Email not found");
}

$otp = rand(100000,999999);

$_SESSION['admin_otp'] = $otp;
$_SESSION['admin_otp_email'] = $email;
$_SESSION['admin_otp_time'] = time();

$mail = new PHPMailer(true);
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'xahmedmalik30600@gmail.com';     // apna gmail
$mail->Password = 'tentqmoojbfhqwku';             // gmail app password
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('YOUR_GMAIL@gmail.com','Admin Panel');
$mail->addAddress($email);

$mail->isHTML(true);
$mail->Subject = 'Admin Password Reset OTP';
$mail->Body = "
<h3>Password Reset</h3>
<p>Your OTP is:</p>
<h2>$otp</h2>
<p>Valid for 5 minutes</p>
";

if(!$mail->send()){
    die("Mailer Error: ".$mail->ErrorInfo);
}

header("Location: admin_verify_otp.php");
exit;
