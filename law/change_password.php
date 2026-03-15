<?php
session_start();
include "conn.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
$message = "";

// Fetch current admin info
$admin = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM admin WHERE id='$admin_id'")
);

if (isset($_POST['change'])) {
    $old_pass = $_POST['old_password'];
    $new_pass = $_POST['new_password'];
    $confirm_pass = $_POST['confirm_password'];

    // 1 — Check old password
    if (!password_verify($old_pass, $admin['password'])) {
        $message = "<p style='color:red;'>❌ Old password is incorrect!</p>";
    }
    // 2 — Check new match
    elseif ($new_pass !== $confirm_pass) {
        $message = "<p style='color:red;'>❌ New passwords do not match!</p>";
    }
    else {
        // 3 — Hash new password
        $hashed = password_hash($new_pass, PASSWORD_DEFAULT);

        // 4 — Update in database
        mysqli_query($conn, "UPDATE admin SET password='$hashed' WHERE id='$admin_id'");

        $message = "<p style='color:green;'>✅ Password changed successfully!</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
    <style>
        body { font-family: Arial; background:#f7f7f7; margin:0; }
        .container{
            width:400px; margin:60px auto;
            background:#fff; padding:20px;
            border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);
        }
        input{
            width:100%; padding:10px; margin:10px 0;
            border:1px solid #ccc; border-radius:5px;
        }
        button{
            padding:10px 15px; background:#6b5427;
            border:none; color:white; border-radius:6px;
            cursor:pointer; width:100%;
        }
    </style>
</head>
<body>

<?php include "sidebar.php"; ?>

<div class="container">
    <h2>Change Password</h2>
    <?php echo $message; ?>

    <form method="post">
        <label>Old Password</label>
        <input type="password" name="old_password" required>

        <label>New Password</label>
        <input type="password" name="new_password" required>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit" name="change">Update Password</button>
    </form>
</div>

</body>
</html>
