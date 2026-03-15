<?php
session_start();
include "conn.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

/* ======================
   SEARCH PENDING USERS
   ====================== */
$search = "";
if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$where = "status = 0";
if ($search !== "") {
    $s = "%".$search."%";
    $where = "(status = 0) AND (full_name LIKE '$s' OR email LIKE '$s' OR phone LIKE '$s')";
}

$query = "SELECT * FROM all_users WHERE $where ORDER BY created_at DESC";
$res = mysqli_query($conn, $query);
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Panel</title>

<style>
body{
    font-family:Arial;
    margin:0;
    background:#f7f7f7;
}

.container{
    margin-left:0;
    padding:20px;
    transition:0.3s;
}
body.sidebar-open .container{
    margin-left:230px;
}

.card{
    background:#fff;
    padding:16px;
    border-radius:8px;
    box-shadow:0 6px 20px rgba(0,0,0,.05);
    margin-top:16px;
}

input[type=text]{
    padding:8px;
    border-radius:6px;
    border:1px solid #ccc;
    width:260px;
}
button{
    padding:8px 12px;
    border-radius:6px;
    border:none;
    background:#6b5427;
    color:#fff;
    cursor:pointer;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:12px;
}
th,td{
    padding:10px;
    border-bottom:1px solid #eee;
    text-align:left;
}

a.action{
    padding:6px 10px;
    border-radius:6px;
    text-decoration:none;
    color:#fff;
    margin-right:6px;
}
a.approve{background:green}
a.reject{background:#b00}
a.view{background:#6b5427}
</style>
</head>
<body>

<?php include "sidebar.php"; ?>
<?php include "admin_header.php"; ?>

<div class="container">

<!-- SEARCH -->
<form method="get">
    <input type="text" name="search" placeholder="Search name/email/phone"
           value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    <button type="submit">Search</button>
</form>

<!-- PENDING USERS -->
<div class="card">
<h3>Pending Users (<?= mysqli_num_rows($res); ?>)</h3>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>User Type</th>
    <th>Created</th>
    <th>Actions</th>
</tr>

<?php while($row = mysqli_fetch_assoc($res)): ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= htmlspecialchars($row['full_name']); ?></td>
    <td><?= htmlspecialchars($row['email']); ?></td>
    <td><?= htmlspecialchars($row['phone']); ?></td>
    <td><?= htmlspecialchars($row['user_type']); ?></td>
    <td><?= $row['created_at']; ?></td>
    <td>
        <a class="action view" href="admin_view.php?id=<?= $row['id']; ?>">View</a>
        <a class="action approve" href="approve.php?id=<?= $row['id']; ?>">Approve</a>
        <a class="action reject" href="reject.php?id=<?= $row['id']; ?>">Reject</a>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>

</div>
</body>
</html>
