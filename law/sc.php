<?php 
include "conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    // Password match
    if ($password !== $confirm) {
        die("Passwords do not match!");
    }

    // Duplicate check ALL_USERS ONLY
    $check = mysqli_query($conn, "SELECT * FROM all_users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        die("Email already exists!");
    }

    $hashed = password_hash($password, PASSWORD_BCRYPT);

    // Insert into all_users as pending client
    $sql = "INSERT INTO all_users 
            (full_name, email, phone, address, password, user_type, status, created_at)
            VALUES
            ('$full_name', '$email', '$phone', '$address', '$hashed', 'client', 0, NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "Signup Completed! Waiting for admin approval.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #aa9166; 
            position: relative;
        }

        .back-button {
            position: absolute;
            top: 20px;
            left: 20px;
            padding: 10px 20px;
            background-color: #aa9166;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            transition: .3s ease;
        }

        .signup-container {
            display: flex;
            width: 100%;
            max-width: 960px;
            height: 80vh; 
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            background-color: #ffffff;
        }

        .image-section {
            flex: 1.5;
            background-image: url('img/signpic.jpg');
            background-size: cover;
            background-position: center;
        }

        .form-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .form-header {
            font-size: 24px;
            color: #aa9166;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .input-field {
            width: 100%;
            max-width: 280px;
            padding: 10px;
            margin: 10px 0;
            border: 2px solid #aa9166;
            border-radius: 8px;
        }

        .submit-btn {
            width: 100%;
            max-width: 280px;
            padding: 12px;
            background-color: #aa9166;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<a href="index.php" class="back-button">Back</a>

<div class="signup-container">
    <div class="image-section"></div>

    <div class="form-section">
        <h1 class="form-header">Sign Up As A Client</h1>

        <form action="sc.php" method="POST" style="width:100%; max-width:300px; display:flex; flex-direction:column; align-items:center;">

            <input type="text" name="full_name" class="input-field" placeholder="Full Name" required>

            <input type="email" name="email" class="input-field" placeholder="Email Address" required>

            <input type="text" name="phone" class="input-field" placeholder="Phone Number" required>

            <input type="text" name="address" class="input-field" placeholder="Full Address" required>

            <input type="password" name="password" class="input-field" placeholder="Password" required>

            <input type="password" name="confirm_password" class="input-field" placeholder="Confirm Password" required>

            <button type="submit" class="submit-btn">Sign Up</button>
        </form>

        <div class="footer-text">
            <p>Already have an account? <a href="loginclients.php">Log In Here</a></p>
        </div>
    </div>
</div>

</body>
</html>
