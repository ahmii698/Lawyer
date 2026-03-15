<?php
session_start();
require "conn.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: admin_login.php");
    exit;
}

$email = trim($_POST['email']);
$password = trim($_POST['password']);

// ---- SAFE QUERY ----
$sql = "SELECT id, email, password, name FROM admin WHERE email = ? LIMIT 1";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// ---- NOT FOUND ----
if ($result->num_rows === 0) {
    header("Location: admin_login.php?err=" . urlencode("Admin not found"));
    exit;
}

$row = $result->fetch_assoc();

// ---- PASSWORD CHECK ----
if (password_verify($password, $row['password'])) {

    $_SESSION['admin_id'] = $row['id'];
    $_SESSION['admin_email'] = $row['email'];
    $_SESSION['admin_name'] = $row['name'];

    header("Location: admin_panel.php");
    exit;

} else {
    header("Location: admin_login.php?err=" . urlencode("Wrong password"));
    exit;
}
?>
