<?php
include("conn.php");

$lawyer_name = "";
$lawyer_type = "";
$lawyer_id   = 0;

/* ===== LAWYER DATA LOAD (GET se) ===== */
if (isset($_GET['lawyer_id'])) {
    $lawyer_id = (int)$_GET['lawyer_id'];

    $lawyer_res = mysqli_query(
        $conn,
        "SELECT full_name, lawyer_type 
         FROM lawyers 
         WHERE id = $lawyer_id"
    );

    if (mysqli_num_rows($lawyer_res) == 1) {
        $lawyer = mysqli_fetch_assoc($lawyer_res);
        $lawyer_name = $lawyer['full_name'];
        $lawyer_type = $lawyer['lawyer_type'];
    } else {
        die("Invalid Lawyer");
    }
} else {
    die("Lawyer not selected");
}

/* ===== FORM SUBMIT ===== */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 🔴 HIDDEN FIELD SE AAYE GA
    $lawyer_id = (int)$_POST['lawyer_id'];

    $name  = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $appointment_type = $_POST['appointment_type'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];

    $reason   = $_POST['reason'];
    $attorney = $_POST['attorney'];
    $notes    = $_POST['notes'];

    $stmt = $conn->prepare("
        INSERT INTO appointments 
        (lawyer_id, name, email, phone, appointment_type, appointment_date, appointment_time, reason, attorney, notes, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ");

    $stmt->bind_param(
        "isssssssss",
        $lawyer_id,
        $name,
        $email,
        $phone,
        $appointment_type,
        $appointment_date,
        $appointment_time,
        $reason,
        $attorney,
        $notes
    );

    if ($stmt->execute()) {
        echo "<script>alert('Appointment booked successfully');</script>";
    } else {
        echo "<script>alert('Error booking appointment');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Law Firm Appointment Form</title>

<style>
body {
    font-family: Arial;
    background: #aa9166;
    display: flex;
    justify-content: center;
    padding: 30px;
    flex-direction: column;
    align-items: center;
}
.form-container {
    background: white;
    padding: 30px;
    width: 600px;
    border-radius: 8px;
}
.form-group {
    margin-bottom: 15px;
}
.form-group label {
    font-weight: bold;
}
.form-group input,
.form-group textarea,
.form-group select {
    width: 100%;
    padding: 10px;
}
</style>
</head>

<body>

<div class="form-container">
<h2>Law Firm Appointment Form</h2>

<form method="POST">

<!-- 🔴🔴🔴 YEH SAB SE IMPORTANT LINE HAI 🔴🔴🔴 -->
<input type="hidden" name="lawyer_id" value="<?php echo $lawyer_id; ?>">

<div class="form-group">
    <label>Full Name</label>
    <input type="text" name="name" required>
</div>

<div class="form-group">
    <label>Email</label>
    <input type="email" name="email" required>
</div>

<div class="form-group">
    <label>Phone</label>
    <input type="text" name="phone" required>
</div>

<div class="form-group">
    <label>Selected Lawyer</label>
    <input type="text" name="attorney"
           value="<?php echo htmlspecialchars($lawyer_name); ?>"
           readonly>
</div>

<div class="form-group">
    <label>Practice Area</label>
    <input type="text"
           value="<?php echo htmlspecialchars($lawyer_type); ?>"
           readonly>
</div>

<div class="form-group">
    <label>Appointment Type</label>
    <select name="appointment_type">
        <option value="consultation">Consultation</option>
        <option value="court_hearing">Court Hearing</option>
        <option value="legal_advice">Legal Advice</option>
    </select>
</div>

<div class="form-group">
    <label>Date</label>
    <input type="date" name="appointment_date" required>
</div>

<div class="form-group">
    <label>Time</label>
    <input type="time" name="appointment_time" required>
</div>

<div class="form-group">
    <label>Reason</label>
    <textarea name="reason"></textarea>
</div>

<div class="form-group">
    <label>Notes</label>
    <textarea name="notes"></textarea>
</div>

<div class="form-group">
    <input type="submit" value="Book Appointment">
</div>

</form>
</div>

</body>
</html>
