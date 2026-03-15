<?php
include "conn.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $address = $_POST["address"];
    $lawyer_type = $_POST["lawyer_type"];
    $experience_years = $_POST["experience_years"];
    $total_cases = $_POST["total_cases"];
    $won_cases = $_POST["won_cases"];
    $pending_cases = $_POST["pending_cases"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm_password"];

    // Password Match
    if ($password !== $confirm) {
        die("Passwords do not match!");
    }

    // Check duplicate in all_users
    $check = mysqli_query($conn, "SELECT * FROM all_users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        die("Email already exists!");
    }

    // Hash Password
    $hashed = password_hash($password, PASSWORD_BCRYPT);

    // INSERT INTO all_users
    $sql1 = "INSERT INTO all_users 
(full_name, email, phone, address, password, user_type, lawyer_type, status, created_at)
VALUES
('$full_name', '$email', '$phone', '$address', '$hashed', 'lawyer', '$lawyer_type', 0, NOW())";


    // INSERT INTO lawyer_extra
  $sql2 = "INSERT INTO lawyer_extra
(email, lawyer_type, address, experience_years, total_cases, won_cases, pending_cases)
VALUES
('$email', '$lawyer_type', '$address', '$experience_years', '$total_cases', '$won_cases', '$pending_cases')";


    if (mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2)) {
        echo "Signup Completed! Waiting for Admin Approval.";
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
  <title>Lawyer Sign-Up</title>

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
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .back-button:hover {
      background-color: #6b5427;
      transform: scale(1.05);
    }

    .signup-container {
      display: flex;
      width: 100%;
      max-width: 960px;
      height: 90vh;  
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);  
      background-color: #ffffff;
    }

    .image-section {
      flex: 1.5;
      background-image: url('img/sign2.jpg'); 
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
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
      text-align: center;
    }

    .input-field {
      width: 100%;
      max-width: 300px;
      padding: 10px;
      margin: 10px 0;
      border: 2px solid #aa9166;
      border-radius: 8px;
      font-size: 14px;
      transition: border 0.3s ease;
    }

    .input-field:focus {
      border-color: #6b5427;
      outline: none;
    }

    .submit-btn {
      width: 100%;
      max-width: 300px;
      padding: 12px;
      background-color: #aa9166;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      margin-top: 15px;
    }

    .submit-btn:hover {
      background-color: #6b5427;
    }

    .footer-text {
      margin-top: 20px;
      font-size: 14px;
      color: #aa9166;
      text-align: center;
    }

    .footer-text a {
      text-decoration: none;
      color: #aa9166;
    }

    .footer-text a:hover {
      text-decoration: underline;
    }

     @media (max-width: 768px) {
      .signup-container {
        flex-direction: column;
        height: auto;
      }

      .image-section {
        height: 200px;
      }

      .form-section {
        padding: 15px;
      }
    }
  </style>

</head>
<body>

   <a href="index.php" class="back-button">Back</a>

   <div class="signup-container">
    <div class="image-section"></div>

       <div class="form-section">
          <h1 class="form-header">Sign Up As A Lawyer</h1>

          <form action="sl.php" method="POST"
          style="width: 100%; max-width: 300px; display: flex; flex-direction: column; align-items: center;">

              <input type="text" name="full_name" class="input-field" placeholder="Full Name" required>
              <input type="email" name="email" class="input-field" placeholder="Email Address" required>
              <input type="text" name="phone" class="input-field" placeholder="Phone Number" required>
              <input type="text" name="address" class="input-field" placeholder="Address" required>
              <select name="lawyer_type" class="input-field" required>
    <option value="">Select Lawyer Type</option>
    <option value="Criminal">Criminal Lawyer</option>
    <option value="Family">Family Lawyer</option>
    <option value="Civil">Civil Lawyer</option>
    <option value="Corporate">Corporate Lawyer</option>
    <option value="Tax">Tax Lawyer</option>
    <option value="Property">Property Lawyer</option>
</select>


              <input type="number" name="experience_years" class="input-field" placeholder="Experience (Years)" required>
              <input type="number" name="total_cases" class="input-field" placeholder="Total Cases" required>
              <input type="number" name="won_cases" class="input-field" placeholder="Won Cases" required>
              <input type="number" name="pending_cases" class="input-field" placeholder="Pending Cases" required>

              <input type="password" name="password" class="input-field" placeholder="Password" required>
              <input type="password" name="confirm_password" class="input-field" placeholder="Confirm Password" required>

              <button type="submit" class="submit-btn">Sign Up</button>
          </form>

          <div class="footer-text">
              <p>Already have an account? <a href="loginlawyers.php">Log In Here</a></p>
          </div>

      </div>
   </div>

</body>
</html>
