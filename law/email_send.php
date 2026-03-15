<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$message = "";

/* =========================
   AUTO FILL RECEIVER EMAIL
   ========================= */
$auto_to_email = "";
if (isset($_GET['email'])) {
    $auto_to_email = $_GET['email'];
}

if (isset($_POST['send'])) {

    $from_email = $_POST['from_email'];
    $to_email   = $_POST['to_email'];
    $subject    = $_POST['subject'];
    $body       = $_POST['body'];

    $mail = new PHPMailer\PHPMailer\PHPMailer();
    $mail->isSMTP();
    $mail->Host = "smtp.gmail.com";
    $mail->SMTPAuth = true;

    // 🔐 Gmail App Password
    $mail->Username = $from_email;
    $mail->Password = "tentqmoojbfhqwku"; // <-- apna app password

    $mail->SMTPSecure = "tls";
    $mail->Port = 587;

    $mail->setFrom($from_email, "Admin Panel");
    $mail->addAddress($to_email);

    $mail->Subject = $subject;
    $mail->Body    = $body;

    if ($mail->send()) {
        $message = "✅ Email sent successfully!";
    } else {
        $message = "❌ Error: " . $mail->ErrorInfo;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send Email</title>
    <style>
        body { font-family: Arial; background:#f7f7f7; margin:0; }
        .container{
            width:500px; margin:50px auto;
            background:#fff; padding:20px;
            border-radius:8px;
            box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        input, textarea{
            width:100%; padding:10px; margin:10px 0;
            border:1px solid #ccc; border-radius:5px;
        }
        button{
            padding:10px 15px;
            background:#6b5427;
            border:none; color:#fff;
            border-radius:6px;
            cursor:pointer;
        }
        .msg{
            background:#d4ffd4;
            padding:10px;
            border-radius:5px;
            margin-bottom:10px;
        }
        .back{
            display:inline-block;
            margin-bottom:10px;
            color:#6b5427;
            text-decoration:none;
            font-weight:bold;
        }
    </style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="container">

<a class="back" href="admin_view_reports.php">← Back</a>

<h2>📧 Send Email</h2>

<?php if ($message != "") echo "<div class='msg'>$message</div>"; ?>

<form method="post">

    <label>Admin Gmail (From)</label>
    <input type="email" name="from_email" required placeholder="yourgmail@gmail.com">

    <label>Receiver Email</label>
    <input type="email"
           name="to_email"
           required
           value="<?= htmlspecialchars($auto_to_email) ?>"
           placeholder="receiver@gmail.com">

    <label>Subject</label>
    <input type="text" name="subject" required>

    <label>Message</label>
    <textarea name="body" rows="5" required></textarea>

    <button type="submit" name="send">Send Email</button>

</form>
</div>

</body>
</html>
