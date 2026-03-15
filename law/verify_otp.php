<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp = $_POST['otp'];

    if ($otp == $_SESSION['reset_otp']) {
        header("Location: new_password.php");
        exit();
    } else {
        echo "<script>alert('Invalid OTP!');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>
</head>
<body>

<h2>Verify OTP</h2>

<form method="POST">
    <input type="number" name="otp" placeholder="Enter OTP" required>
    <button type="submit">Verify</button>
</form>

</body>
</html>
