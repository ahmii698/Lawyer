<?php
session_start();
include("conn.php");

/* =========================
   ADMIN AUTH CHECK
   ========================= */
if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

/* =========================
   DELETE LAWYER (SAFE)
   ========================= */
if (isset($_GET['delete'])) {

    $lawyer_id = (int)$_GET['delete'];

    $del = mysqli_query(
        $conn,
        "DELETE FROM lawyers WHERE id = $lawyer_id"
    );

    if (!$del) {
        die("Delete failed: " . mysqli_error($conn));
    }

    header("Location: lawyers_list.php?msg=deleted");
    exit;
}

/* =========================
   FETCH LAWYERS
   ========================= */
$res = mysqli_query(
    $conn,
    "SELECT * FROM lawyers ORDER BY created_at DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>All Lawyers</title>

<style>
body{
    font-family:Arial;
    background:#f4f4f4;
    margin:0;
}
.container{
    max-width:1500px;
    margin:auto;
    padding:30px;
}
h2{
    text-align:center;
    color:#6b5427;
    margin-bottom:25px;
}
table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    font-size:13px;
}
th,td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}
th{
    background:#6b5427;
    color:#fff;
}
.badge{
    padding:4px 8px;
    border-radius:6px;
    color:#fff;
    font-size:12px;
}
.active{background:#28a745;}
.inactive{background:#dc3545;}

.btn-del{
    padding:6px 10px;
    background:#dc3545;
    color:#fff;
    border-radius:6px;
    text-decoration:none;
}
.btn-del:hover{
    background:#b02a37;
}
.msg{
    background:#d4edda;
    padding:10px;
    margin-bottom:15px;
    text-align:center;
    color:#155724;
}
</style>
</head>

<body>
<div class="container">

<h2>All Registered Lawyers</h2>

<?php if(isset($_GET['msg'])): ?>
<div class="msg">Lawyer deleted successfully</div>
<?php endif; ?>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Full Name</th>
    <th>Email</th>
    <th>Phone</th>
    <th>Address</th>
    <th>Category</th>
    <th>Experience</th>
    <th>Total Cases</th>
    <th>Won Cases</th>
    <th>Pending Cases</th>
    <th>Status</th>
    <th>Created At</th>
    <th>Action</th>
</tr>
</thead>

<tbody>
<?php if(mysqli_num_rows($res) > 0): ?>
<?php while($row = mysqli_fetch_assoc($res)): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['full_name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
    <td><?= $row['phone'] ?></td>
    <td><?= htmlspecialchars($row['address']) ?></td>
    <td><?= $row['lawyer_type'] ?></td>
    <td><?= $row['experience_years'] ?> yrs</td>
    <td><?= $row['total_cases'] ?></td>
    <td><?= $row['won_cases'] ?></td>
    <td><?= $row['pending_cases'] ?></td>
    <td>
        <span class="badge <?= $row['status']=='active'?'active':'inactive' ?>">
            <?= $row['status'] ?>
        </span>
    </td>
    <td><?= $row['created_at'] ?></td>
    <td>
        <a class="btn-del"
           href="lawyers_list.php?delete=<?= $row['id'] ?>"
           onclick="return confirm('Are you sure you want to delete this lawyer?')">
           Delete
        </a>
    </td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="13">No lawyers found</td>
</tr>
<?php endif; ?>
</tbody>
</table>

</div>
</body>
</html>
