<?php
session_start();
include "conn.php";

if (!isset($_SESSION['admin_id'])) {
    die("Unauthorized");
}

$id = (int)$_GET['id'];

mysqli_query($conn,
    "UPDATE lawyers SET status='banned' WHERE id=$id"
);

header("Location: admin_panel.php");
exit;
