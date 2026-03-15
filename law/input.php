<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lawyer Info</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }

    .header {
      background-color: #6b5427;
      color: white;
      text-align: center;
      padding: 20px 0;
    }

    .container {
      max-width: 1000px;
      margin: 20px auto;
      background-color: white;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      padding: 20px;
      border-radius: 8px;
    }

    .lawyer-info {
      display: flex;
      justify-content: space-between;
      padding: 20px 0;
      border-bottom: 1px solid #ddd;
    }

    .lawyer-info img {
      border-radius: 50%;
      width: 150px;
      height: 150px;
    }

    .lawyer-info .details {
      flex-grow: 1;
      padding-left: 20px;
    }

    .lawyer-info .details h2 {
      margin: 0;
      font-size: 24px;
      color: #6b5427;
    }

    .lawyer-info .details p {
      font-size: 16px;
      color: #333;
    }

    .appointment-btn {
      display: block;
      width: 200px;
      margin: 30px auto;
      padding: 12px;
      background-color: #aa9166;
      color: white;
      text-align: center;
      font-size: 18px;
      text-decoration: none;
      border-radius: 5px;
      border: none;
      cursor: pointer;
      transition: background-color 0.3s;
    }

    .appointment-btn:hover {
      background-color: #6b5427;
    }
  </style>
</head>
<body>

  <div class="header">
    <h1>Lawyer Information</h1>
  </div>

  <div class="container">
    <div class="lawyer-info">
      <img src="img/testimonial-4.jpg" alt="Lawyer Photo">
      <div class="details">
        <h2>Kamala harris</h2>
        <p><strong>Specialization:</strong> Family Law, Divorce Law</p>
        <p><strong>Experience:</strong> 15+ Years</p>
        <p><strong>Contact:</strong> Kanun@info.com</p>
        <p><strong>Office Address:</strong> 123 Main St, Suite 456, City, U.K</p>
      </div>
      <img src="img/testimonial-2.jpg" alt="Lawyer Photo">
      <div class="details">
        <h2>Yusana bold</h2>
        <p><strong>Specialization:</strong> Family Law, Divorce Law </p>
        <p><strong>Experience:</strong> 11+ Years</p>
        <p><strong>Contact:</strong> Kanun@info.com</p>
        <p><strong>Office Address:</strong> 123 Main St, Suite 456, City, U.K</p>
      </div>
      
    </div>

    <a href="appo.php" class="appointment-btn">Book Appointment</a>
  </div>

</body>
</html>
