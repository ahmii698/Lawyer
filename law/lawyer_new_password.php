<?php
session_start();
include "conn.php";

if (!isset($_SESSION['lawyer_reset_email'])) {
    header("Location: loginlawyers.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pass = $_POST['password'];
    $email = $_SESSION['lawyer_reset_email'];

    $hashed = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "UPDATE lawyers SET password='$hashed' WHERE email='$email'";
    mysqli_query($conn, $sql);

    session_unset();
    echo "<script>alert('Password updated successfully!'); window.location='loginlawyers.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>New Password</title>
</head>
<body>

<h2>Create New Password (Lawyer)</h2>

<form method="POST">
    <input type="password" name="password" placeholder="New Password" required>
    <button type="submit">Update Password</button>
</form>

</body>
</html>
