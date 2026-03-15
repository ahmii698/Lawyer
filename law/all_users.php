<?php
session_start();
include "conn.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: admin_login.php");
    exit;
}

/* ======================
   DELETE USER
====================== */
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM all_users WHERE id=$id");
    echo "<script>alert('User deleted successfully');window.location='all_users.php';</script>";
    exit;
}

/* ======================
   FILTERS
====================== */
$type   = $_GET['type']   ?? '';
$search = $_GET['search'] ?? '';

?>
<!DOCTYPE html>
<html>
<head>
<title>All Users</title>

<style>
body{font-family:Arial;background:#f7f7f7;margin:0}
.container{max-width:1300px;margin:auto;padding:30px}

.card{
background:#fff;
padding:20px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,.1);
margin-bottom:20px
}

table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ddd;text-align:left}
th{background:#6b5427;color:#fff}

input,select{
padding:8px;width:100%;margin-top:6px
}

button{
background:#6b5427;color:#fff;
border:none;padding:8px 15px;
border-radius:5px;cursor:pointer
}

.action{
padding:6px 10px;
background:#6b5427;
color:#fff;
text-decoration:none;
border-radius:5px;
margin-right:5px;
display:inline-block
}
.delete{background:#dc3545}
.status-active{color:green;font-weight:bold}
.status-pending{color:red;font-weight:bold}
</style>
</head>

<body>

<?php include "sidebar.php"; ?>

<div class="container">

<h2>👥 All Users & Lawyers</h2>

<!-- ======================
     FILTER FORM
====================== -->
<div class="card">
<form method="get">

<label>User Type</label>
<select name="type">
    <option value="">All</option>
    <option value="client" <?= $type=='client'?'selected':'' ?>>Clients</option>
    <option value="lawyer" <?= $type=='lawyer'?'selected':'' ?>>Lawyers</option>
</select>

<label>Search (Name or Email)</label>
<input type="text" name="search" value="<?= htmlspecialchars($search) ?>">

<br><br>
<button type="submit">Apply Filter</button>

</form>
</div>

<?php
/* ======================
   FETCH USERS
====================== */
$sql = "SELECT * FROM all_users WHERE 1";

if ($type != "") {
    $sql .= " AND user_type='$type'";
}

if ($search != "") {
    $sql .= " AND (full_name LIKE '%$search%' OR email LIKE '%$search%')";
}

$sql .= " ORDER BY full_name ASC";

$result = mysqli_query($conn, $sql);
?>

<!-- ======================
     USERS TABLE
====================== -->
<div class="card">
<table>

<tr>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>User Type</th>
<th>Lawyer Type</th>
<th>Status</th>
<th>Created</th>
<th>Actions</th>
</tr>

<?php if(mysqli_num_rows($result)>0): ?>
<?php while($u = mysqli_fetch_assoc($result)): ?>

<tr>
<td><?= htmlspecialchars($u['full_name']) ?></td>
<td><?= htmlspecialchars($u['email']) ?></td>
<td><?= $u['phone'] ?></td>
<td><?= ucfirst($u['user_type']) ?></td>
<td><?= $u['lawyer_type'] ?: "-" ?></td>

<td>
<?php if($u['status']==1): ?>
<span class="status-active">Active</span>
<?php else: ?>
<span class="status-pending">Pending</span>
<?php endif; ?>
</td>

<td><?= $u['created_at'] ?></td>

<td>
<a class="action"
   href="email_center.php?to=<?= urlencode($u['email']) ?>">
📧 Email</a>

<a class="action delete"
   onclick="return confirm('Delete this user permanently?')"
   href="all_users.php?delete=<?= $u['id'] ?>">
🗑 Delete</a>
</td>

</tr>

<?php endwhile; ?>
<?php else: ?>
<tr>
<td colspan="9" style="text-align:center">No users found</td>
</tr>
<?php endif; ?>

</table>
</div>

</div>
</body>
</html>
