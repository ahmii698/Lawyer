<?php
session_start();
include "conn.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

/* =========================
   CHECK LAWYER ID
   ========================= */
$lawyer_id = null;

if (isset($_GET['lawyer_id'])) {
    $lawyer_id = (int)$_GET['lawyer_id'];
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Lawyer Reports</title>

<style>
body{font-family:Arial;background:#f7f7f7;margin:0}
.container{max-width:1100px;margin:auto;padding:30px}
.card{
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 6px 20px rgba(0,0,0,.08);
    margin-bottom:20px
}
table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{padding:12px;border-bottom:1px solid #eee;text-align:left}
th{background:#6b5427;color:#fff}
.back{
    display:inline-block;
    margin-bottom:15px;
    text-decoration:none;
    color:#6b5427;
    font-weight:bold
}
.action{
    padding:6px 10px;
    background:#6b5427;
    color:#fff;
    text-decoration:none;
    border-radius:6px;
    margin-right:5px;
    display:inline-block
}
input, textarea{
    width:100%;
    padding:10px;
    margin-top:8px
}
button{
    background:#6b5427;
    color:#fff;
    border:none;
    padding:10px 15px;
    border-radius:6px;
    margin-top:10px;
    cursor:pointer
}
</style>
</head>

<body>
<div class="container">

<a class="back" href="admin_panel.php">← Back to Admin Panel</a>

<?php
/* =====================================
   SEND EMAIL LOGIC
   ===================================== */
if (isset($_POST['send_email'])) {

    $to = $_POST['to_email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'YOUR_EMAIL@gmail.com';   // admin email
        $mail->Password = 'APP_PASSWORD';           // gmail app password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('YOUR_EMAIL@gmail.com', 'Admin');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = nl2br($message);

        $mail->send();
        echo "<script>alert('Email sent successfully');</script>";

    } catch (Exception $e) {
        echo "<script>alert('Email failed');</script>";
    }
}

/* =====================================
   ALL LAWYERS LIST
   ===================================== */
if ($lawyer_id === null):

$lawyers = mysqli_query($conn,
"SELECT l.id, l.full_name, l.email, COUNT(r.id) AS total_reports
 FROM lawyers l
 LEFT JOIN lawyer_reports r ON r.lawyer_id = l.id
 GROUP BY l.id
 ORDER BY total_reports DESC
");
?>

<div class="card">
<h2>📄 Lawyer Reports (All Lawyers)</h2>

<table>
<tr>
    <th>Lawyer Name</th>
    <th>Total Reports</th>
    <th>Actions</th>
</tr>

<?php while($l = mysqli_fetch_assoc($lawyers)): ?>
<tr>
    <td><?= htmlspecialchars($l['full_name']) ?></td>
    <td><?= $l['total_reports'] ?></td>
    <td>
        <a class="action" href="?lawyer_id=<?= $l['id'] ?>">View Reports</a>
      <a class="action"
   href="email_send.php?email=<?= urlencode($l['email']) ?>">
   📧 Send Email
</a>


       
    </td>
</tr>
<?php endwhile; ?>

</table>
</div>

<?php endif; ?>

<?php
/* =====================================
   EMAIL FORM (ANY LAWYER)
   ===================================== */
if (isset($_GET['email']) && isset($_GET['to'])):
?>
<div class="card">
<h3>📧 Send Email</h3>

<form method="post">
    <input type="hidden" name="to_email" value="<?= htmlspecialchars($_GET['to']) ?>">

    <input type="text" name="subject" placeholder="Email Subject" required>

    <textarea name="message" placeholder="Write message..." required></textarea>

    <button name="send_email">Send Email</button>
</form>
</div>
<?php endif; ?>

<?php
/* =====================================
   SINGLE LAWYER REPORTS
   ===================================== */
if ($lawyer_id !== null):

$lawyerQ = mysqli_query($conn,
    "SELECT full_name, email FROM lawyers WHERE id = $lawyer_id"
);
$lawyer = mysqli_fetch_assoc($lawyerQ);

$reports = mysqli_query($conn,
    "SELECT reason, message, created_at
     FROM lawyer_reports
     WHERE lawyer_id = $lawyer_id
     ORDER BY created_at DESC"
);
?>

<div class="card">
<h2>Reports Against Lawyer</h2>

<p><b>Name:</b> <?= htmlspecialchars($lawyer['full_name']) ?></p>
<p><b>Email:</b> <?= htmlspecialchars($lawyer['email']) ?></p>

<table>
<tr>
    <th>#</th>
    <th>Reason</th>
    <th>Message</th>
    <th>Date</th>
</tr>

<?php $i=1; while($r = mysqli_fetch_assoc($reports)): ?>
<tr>
    <td><?= $i++ ?></td>
    <td><?= htmlspecialchars($r['reason']) ?></td>
    <td><?= htmlspecialchars($r['message']) ?></td>
    <td><?= $r['created_at'] ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>

<?php endif; ?>

</div>
</body>
</html>
