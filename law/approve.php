<?php
session_start();
include "conn.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

$id = intval($_GET['id']);

// fetch user
$user_q = mysqli_query($conn, "SELECT * FROM all_users WHERE id='$id'");
$user = mysqli_fetch_assoc($user_q);

if (!$user) {
    echo "User not found";
    exit;
}

$email = mysqli_real_escape_string($conn, $user['email']);
$user_type = $user['user_type'];
$lawyer_type = mysqli_real_escape_string($conn, $user['lawyer_type']); // 🔥 IMPORTANT

mysqli_begin_transaction($conn);

try {

    if ($user_type === 'lawyer') {

        // fetch extra info
        $extra_q = mysqli_query($conn, "SELECT * FROM lawyer_extra WHERE email='$email'");
        $extra = mysqli_fetch_assoc($extra_q);

        $stmt = "
            INSERT INTO lawyers
            (
                full_name,
                email,
                phone,
                address,
                lawyer_type,
                experience_years,
                total_cases,
                won_cases,
                pending_cases,
                password,
                status,
                created_at
            )
            VALUES
            (
                '".mysqli_real_escape_string($conn, $user['full_name'])."',
                '$email',
                '".mysqli_real_escape_string($conn, $user['phone'])."',
                '".mysqli_real_escape_string($conn, $extra['address'] ?? $user['address'] ?? '')."',
                '$lawyer_type',
                ".intval($extra['experience_years'] ?? 0).",
                ".intval($extra['total_cases'] ?? 0).",
                ".intval($extra['won_cases'] ?? 0).",
                ".intval($extra['pending_cases'] ?? 0).",
                '".mysqli_real_escape_string($conn, $user['password'])."',
                'active',
                NOW()
            )
        ";

        mysqli_query($conn, $stmt);

        // cleanup extra table
        mysqli_query($conn, "DELETE FROM lawyer_extra WHERE email='$email'");

    } else {
        // CLIENT
        $stmt = "
            INSERT INTO clients
            (full_name,email,phone,address,password,created_at)
            VALUES
            (
                '".mysqli_real_escape_string($conn,$user['full_name'])."',
                '$email',
                '".mysqli_real_escape_string($conn,$user['phone'])."',
                '".mysqli_real_escape_string($conn,$user['address'] ?? '')."',
                '".mysqli_real_escape_string($conn,$user['password'])."',
                NOW()
            )
        ";
        mysqli_query($conn, $stmt);
    }

    // approve user
    mysqli_query($conn, "UPDATE all_users SET status=1 WHERE id='$id'");

    mysqli_commit($conn);
    header("Location: admin_panel.php");
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo "Error approving user";
}
