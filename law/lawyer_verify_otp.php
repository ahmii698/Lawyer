<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp = $_POST['otp'];

    if ($otp == $_SESSION['lawyer_reset_otp']) {
        header("Location: lawyer_new_password.php");
        exit();
    } else {
        echo "<script>alert('Incorrect OTP!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>
</head>
<body>

<h2>Enter OTP (Lawyer)</h2>

<form method="POST">
    <input type="number" name="otp" placeholder="Enter OTP" required>
    <button type="submit">Verify</button>
</form>

</body>
</html>
