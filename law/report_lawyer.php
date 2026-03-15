<?php
session_start();
include "conn.php";

/* =========================
   LOGIN CHECK
   ========================= */
if (!isset($_SESSION['user_id'])) {
    die("Login required");
}

/* =========================
   LAWYER ID CHECK
   ========================= */
if (!isset($_GET['lawyer_id'])) {
    die("Invalid lawyer");
}

$lawyer_id = (int)$_GET['lawyer_id'];
$user_id   = $_SESSION['user_id'];

/* =========================
   FORM SUBMIT
   ========================= */
if (isset($_POST['submit'])) {

    $reason  = mysqli_real_escape_string($conn, $_POST['reason']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    /* OPTIONAL: same user same month duplicate report block
       (agar chaho to hata sakte ho)
    */
    $check = mysqli_query($conn,
        "SELECT id FROM lawyer_reports
         WHERE lawyer_id = $lawyer_id
         AND reporter_id = $user_id
         AND MONTH(created_at)=MONTH(CURRENT_DATE())
         AND YEAR(created_at)=YEAR(CURRENT_DATE())"
    );

    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('You already reported this lawyer this month');</script>";
    } else {

        mysqli_query($conn,
            "INSERT INTO lawyer_reports
             (lawyer_id, reporter_id, reason, message, created_at)
             VALUES
             ($lawyer_id, $user_id, '$reason', '$message', NOW())"
        );

        echo "<script>
            alert('Report submitted successfully');
            window.location='index.php';
        </script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Report Lawyer</title>

<style>
body{
    font-family:Arial;
    background:#f7f7f7;
}
.box{
    max-width:500px;
    margin:60px auto;
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 6px 20px rgba(0,0,0,.1)
}
h2{
    margin-top:0;
    color:#dc3545;
    text-align:center
}
select,textarea,button{
    width:100%;
    margin-top:12px;
    padding:10px;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:14px
}
textarea{
    resize:none;
    height:100px
}
button{
    background:#dc3545;
    color:#fff;
    border:none;
    cursor:pointer;
    font-weight:bold
}
button:hover{
    opacity:.9
}
</style>
</head>

<body>

<div class="box">
<h2>🚨 Report Lawyer</h2>

<form method="post">
    <select name="reason" required>
        <option value="">-- Select Reason --</option>
        <option>Delay in work</option>
        <option>Fraud / Scam</option>
        <option>Fake commitment</option>
        <option>Unprofessional behavior</option>
    </select>

    <textarea name="message"
        placeholder="Explain details..."
        required></textarea>

    <button type="submit" name="submit">Submit Report</button>
</form>
</div>

</body>
</html>
