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
   VARIABLES
   ========================= */
$type      = $_GET['type']      ?? '';
$search    = $_GET['search']    ?? '';
$selected  = $_GET['selected']  ?? '';
$toEmail   = $_GET['to']        ?? '';
$msg = "";

/* =========================
   SEND EMAIL
   ========================= */
if (isset($_POST['send'])) {

    $from_email = $_POST['from_email'];
    $to_email   = $_POST['to_email'];
    $subject    = $_POST['subject'];
    $body       = $_POST['body'];

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = $from_email;
        $mail->Password = "tentqmoojbfhqwku";
        $mail->SMTPSecure = "tls";
        $mail->Port = 587;

        $mail->setFrom($from_email, "Admin Panel");
        $mail->addAddress($to_email);

        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        $msg = "✅ Email sent successfully!";
    } catch (Exception $e) {
        $msg = "❌ Email failed";
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Email Center</title>

<style>
body{font-family:Arial;background:#f7f7f7;margin:0}
.container{max-width:1100px;margin:auto;padding:30px}
.card{background:#fff;padding:20px;border-radius:10px;
box-shadow:0 6px 20px rgba(0,0,0,.08);margin-bottom:20px}
input,select,textarea{width:100%;padding:10px;margin-top:8px}
button{background:#6b5427;color:#fff;border:none;
padding:10px 15px;border-radius:6px;cursor:pointer;margin-top:10px}
table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{padding:12px;border-bottom:1px solid #eee}
th{background:#6b5427;color:#fff}
.action{padding:6px 10px;background:#6b5427;color:#fff;
text-decoration:none;border-radius:6px}
.msg{background:#d4ffd4;padding:10px;border-radius:6px;margin-bottom:10px}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="container">
<h2>📧 Email Center</h2>

<?php if($msg!=""): ?><div class="msg"><?= $msg ?></div><?php endif; ?>

<!-- =========================
     FILTER FORM
     ========================= -->
<div class="card">
<form method="get">

<label>Select Category</label>
<select name="type" onchange="this.form.submit()" required>
    <option value="">-- Select --</option>
    <option value="user" <?= $type=='user'?'selected':'' ?>>Users</option>
    <option value="lawyer" <?= $type=='lawyer'?'selected':'' ?>>Lawyers</option>
</select>

<?php if($type!=""): ?>
<label>Select Name (Dropdown)</label>
<select name="selected">
    <option value="">-- Select Name --</option>
    <?php
    $tbl = ($type=='user') ? "all_users" : "lawyers";
    $q = mysqli_query($conn,"SELECT full_name,email FROM $tbl");
    while($row=mysqli_fetch_assoc($q)){
        $val = $row['email'];
        $sel = ($selected==$val)?'selected':'';
        echo "<option value='$val' $sel>{$row['full_name']}</option>";
    }
    ?>
</select>
<?php endif; ?>

<label>Or Search by Name</label>
<input type="text" name="search" value="<?= htmlspecialchars($search) ?>">

<button type="submit">Apply</button>
</form>
</div>

<!-- =========================
     LIST
     ========================= -->
<?php
if ($type!="") {

    $table = ($type=="user") ? "all_users" : "lawyers";

    if ($selected!="") {
        $sql="SELECT full_name,email FROM $table WHERE email='$selected'";
    } else {
        $sql="SELECT full_name,email FROM $table
              WHERE full_name LIKE '%$search%'";
    }

    $res=mysqli_query($conn,$sql);
?>
<div class="card">
<table>
<tr><th>Name</th><th>Email</th><th>Action</th></tr>

<?php while($r=mysqli_fetch_assoc($res)): ?>
<tr>
<td><?= htmlspecialchars($r['full_name']) ?></td>
<td><?= htmlspecialchars($r['email']) ?></td>
<td>
<a class="action" href="?to=<?= urlencode($r['email']) ?>">Send Email</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
<?php } ?>

<!-- =========================
     EMAIL FORM
     ========================= -->
<?php if($toEmail!=""): ?>
<div class="card">
<form method="post">
<label>Admin Gmail</label>
<input type="email" name="from_email" required>

<label>To</label>
<input type="email" name="to_email" value="<?= $toEmail ?>" readonly>

<label>Subject</label>
<input type="text" name="subject" required>

<label>Message</label>
<textarea name="body" rows="5" required></textarea>

<button name="send">Send Email</button>
</form>
</div>
<?php endif; ?>

</div>
</body>
</html>
