<?php
session_start();
include "conn.php";

if (!isset($_SESSION['lawyer_id'])) {
    die("Unauthorized");
}

$id = (int)$_GET['id'];
$status = $_GET['status'];
$lawyer_id = $_SESSION['lawyer_id'];

mysqli_query($conn,
    "UPDATE appointments 
     SET status='$status' 
     WHERE id=$id AND lawyer_id=$lawyer_id"
);

header("Location: lawyer_dashboard.php");
