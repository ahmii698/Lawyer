<?php
session_start();
include "conn.php";

if (!isset($_SESSION['reset_email'])) {
    header("Location: loginclients.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $pass = $_POST['password'];
    $email = $_SESSION['reset_email'];

    $hashed = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "UPDATE clients SET password='$hashed' WHERE email='$email'";
    mysqli_query($conn, $sql);

    session_unset();
    echo "<script>alert('Password updated successfully!'); window.location='loginclients.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>New Password</title>
</head>
<body>

<h2>Create New Password</h2>

<form method="POST">
    <input type="password" name="password" placeholder="New Password" required>
    <button type="submit">Update Password</button>
</form>

</body>
</html>
