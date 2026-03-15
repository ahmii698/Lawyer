<?php
session_start();
include "conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];       // corrected
    $password = $_POST['password'];

    $sql = "SELECT * FROM lawyers WHERE email='$email'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) == 1) {

        $row = mysqli_fetch_assoc($res);

        if (password_verify($password, $row['password'])) {

            // SESSION SET
            $_SESSION['lawyer_id'] = $row['id'];
            $_SESSION['lawyer_name'] = $row['full_name'];

            // REDIRECT
           header("Location: lawyer_dashboard.php");

            exit();

        } else {
            $error = "❌ Wrong Password!";
        }

    } else {
        $error = "❌ Email not found!";
    }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Lawyers</title>

    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url('img/l2.jpg');
            background-size: cover;
            background-position: center;
        }
        .back-btn {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 10px 20px;
            background-color: #6b5427;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
        }
        .login-container {
            background-color: rgba(170, 145, 102, 0.8);
            border-radius: 15px;
            width: 350px;
            padding: 40px;
            text-align: center;
            color: white;
        }
        .input-field {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            background-color: #fff;
            font-size: 16px;
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            background-color: #6b5427;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            cursor: pointer;
        }
        .signup-link {
            color: white;
            text-decoration: none;
        }
    </style>
</head>
<body>

<button class="back-btn" onclick="window.history.back()">Back</button>

<div class="login-container">

    <h2>Lawyer Login</h2>

    <!-- SHOW ERROR IF EXISTS -->
    <?php if (!empty($error)) { echo "<p style='color: yellow;'>$error</p>"; } ?>

    <form action="loginlawyers.php" method="POST">

        <input type="email" name="email" class="input-field" placeholder="Enter Email" required>

        <input type="password" name="password" class="input-field" placeholder="Enter Password" required>

        <button type="submit" class="submit-btn">Login</button>

        <br><br>
        <a href="sl.php" class="signup-link">Don't have an account? Sign up</a>
        <a href="lawyer_forgot_password.php" class="signup-link">Forgot Password?</a>

    </form>

</div>

</body>
</html>

