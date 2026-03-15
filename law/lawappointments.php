<?php
session_start();
include "conn.php";

// Ensure lawyer is logged in
if (!isset($_SESSION['lawyer_id'])) {
    header("Location: loginlawyers.php");
    exit;
}

$lawyer_id = $_SESSION['lawyer_id'];

// Fetch lawyer info
$lawyer_res = mysqli_query($conn, "SELECT * FROM lawyers WHERE id=$lawyer_id");
$lawyer = mysqli_fetch_assoc($lawyer_res);

// Get today's date for upcoming appointments
$today = date('Y-m-d');

// Fetch lawyer's appointments (pending + approved) from today onwards
$apps = mysqli_query($conn, "
    SELECT * FROM appointments 
    WHERE lawyer_id=$lawyer_id 
      AND appointment_date >= '$today' 
      AND status IN ('pending','approved')
    ORDER BY appointment_date ASC, appointment_time ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Lawyer Dashboard - Appointments</title>
<style>
body {
    margin:0;
    font-family: Arial, sans-serif;
    background: #f4f4f4;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 250px;
    height: 100vh;
    background: #3b2f1c;
    position: fixed;
    color: white;
}
.sidebar h2 {
    text-align: center;
    padding: 20px;
    border-bottom: 1px solid #aa9166;
}
.sidebar a {
    display: block;
    padding: 15px 20px;
    color: white;
    text-decoration: none;
}
.sidebar a:hover {
    background: #aa9166;
}

/* ===== MAIN ===== */
.main {
    margin-left: 250px;
    padding: 30px;
}

/* HEADER */
.header {
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 2px 10px rgba(0,0,0,.1);
}
.header h1 {
    margin: 0;
    color: #3b2f1c;
}
.header p {
    color: #777;
}

/* TABLE CARD */
.card {
    background: white;
    margin-top: 30px;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,.1);
}
.card table {
    width: 100%;
    border-collapse: collapse;
}
.card th, .card td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}
.card th {
    background: #aa9166;
    color: white;
    text-align: left;
}
.status {
    font-weight: bold;
}
.approved { color: green; }
.rejected { color: red; }
.pending { color: orange; }

.btn {
    padding: 6px 12px;
    border-radius: 5px;
    text-decoration: none;
    color: white;
    font-size: 13px;
}
.accept { background: green; }
.reject { background: red; }

</style>
</head>
<body>

<div class="sidebar">
    <h2>Lawyer Panel</h2>
    <a href="lawyer_dashboard.php">🏠 Dashboard</a>
    <a href="lawappointments.php">📅 Appointments</a>
    <a href="#">👥 Old Clients</a>
    <a href="#">📂 Case Files</a>
    <a href="#">📄 Court Documents</a>
    <a href="#">⏰ Reminders</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<div class="main">
    <div class="header">
        <h1><?= htmlspecialchars($lawyer['full_name']); ?></h1>
        <p><?= htmlspecialchars($lawyer['lawyer_type']); ?> Lawyer</p>
    </div>

    <div class="card">
        <h2>My Appointments</h2>

        <table>
            <tr>
                <th>Client</th>
                <th>Phone</th>
                <th>Reason</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if(mysqli_num_rows($apps) == 0): ?>
                <tr>
                    <td colspan="7" style="text-align:center;">No upcoming appointments</td>
                </tr>
            <?php else: ?>
                <?php while($row = mysqli_fetch_assoc($apps)): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']); ?></td>
                        <td><?= htmlspecialchars($row['phone']); ?></td>
                        <td><?= htmlspecialchars($row['reason']); ?></td>
                        <td><?= $row['appointment_date']; ?></td>
                        <td><?= $row['appointment_time']; ?></td>
                        <td class="status <?= $row['status']; ?>"><?= ucfirst($row['status']); ?></td>
                        <td>
                            <?php if($row['status']=='pending'): ?>
                                <a class="btn accept" href="update_status.php?id=<?= $row['id']; ?>&status=approved">Accept</a>
                                <a class="btn reject" href="update_status.php?id=<?= $row['id']; ?>&status=rejected">Reject</a>
                            <?php else: ?>
                                ---
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>
