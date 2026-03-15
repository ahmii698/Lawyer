<?php
session_start();
include "conn.php";
if (!isset($_SESSION['admin_id'])) { header("Location: admin_login.php"); exit; }
$id = intval($_GET['id']);
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM all_users WHERE id = $id"));
if (!$user) { echo "User not found"; exit; }
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>View User</title>
<style>body{font-family:Arial;padding:20px}</style>
</head>
<body>
  <a href="admin_panel.php">← Back</a>
  <h2>View: <?php echo htmlspecialchars($user['full_name']); ?></h2>
  <p><b>Email:</b> <?php echo htmlspecialchars($user['email']); ?></p>
  <p><b>Phone:</b> <?php echo htmlspecialchars($user['phone']); ?></p>
  <p><b>User Type:</b> <?php echo htmlspecialchars($user['user_type']); ?></p>
  <p><b>Status:</b> <?php echo $user['status']==0? 'Pending': ($user['status']==1?'Approved':'Rejected'); ?></p>

<?php if ($user['user_type'] === 'lawyer'): 
    $email = mysqli_real_escape_string($conn, $user['email']);
    $extra = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM lawyer_extra WHERE email='$email'"));
    if ($extra) {
?>
    <h3>Lawyer Extra Info</h3>
    <p><b>Address:</b> <?php echo htmlspecialchars($extra['address']); ?></p>
    <p><b>Experience (years):</b> <?php echo htmlspecialchars($extra['experience_years']); ?></p>
    <p><b>Total Cases:</b> <?php echo htmlspecialchars($extra['total_cases']); ?></p>
    <p><b>Won Cases:</b> <?php echo htmlspecialchars($extra['won_cases']); ?></p>
    <p><b>Pending Cases:</b> <?php echo htmlspecialchars($extra['pending_cases']); ?></p>
<?php } else { ?>
    <p><i>No extra info found.</i></p>
<?php } endif; ?>

  <p>
    <a href="approve.php?id=<?php echo $user['id']; ?>">Approve</a> |
    <a href="reject.php?id=<?php echo $user['id']; ?>">Reject</a>
  </p>
</body>
</html>
