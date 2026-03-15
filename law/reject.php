<?php
session_start();
include "conn.php";
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit; }

$id = intval($_GET['id']);
mysqli_query($conn, "UPDATE all_users SET status=2 WHERE id='$id'");
header("Location: admin_panel.php");
exit;
