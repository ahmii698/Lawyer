<?php
include "conn.php";

if (!isset($_GET['type'])) {
    die("Invalid category");
}

$type = mysqli_real_escape_string($conn, $_GET['type']);

/* pagination setup */
$limit = 18; // 6 rows × 3 lawyers
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;

$offset = ($page - 1) * $limit;

/* total count */
$total_q = mysqli_query(
    $conn,
    "SELECT COUNT(*) as total 
     FROM lawyers 
     WHERE status='active' AND lawyer_type='$type'"
);
$total_row = mysqli_fetch_assoc($total_q);
$total = $total_row['total'];
$total_pages = ceil($total / $limit);

/* data query */
$res = mysqli_query(
    $conn,
    "SELECT * FROM lawyers 
     WHERE status='active' AND lawyer_type='$type'
     LIMIT $limit OFFSET $offset"
);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title><?php echo $type; ?> Lawyers</title>

<style>
body{font-family:Arial;background:#f7f7f7;margin:0}

.container{
    max-width:1200px;
    margin:auto;
    padding:40px 20px;
}

h2{
    text-align:center;
    color:#6b5427;
    margin-bottom:30px;
}

/* 3 BOXES PER ROW */
.grid{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:25px;
}

/* CARD */
.card{
    background:#fff;
    padding:22px;
    border-radius:14px;
    box-shadow:0 6px 18px rgba(0,0,0,.08);
    transition:.3s;
}
.card:hover{
    transform:translateY(-6px);
    box-shadow:0 10px 25px rgba(0,0,0,.12);
}

.card h3{
    margin:0 0 10px;
    color:#6b5427;
    font-size:18px;
}

.card p{
    margin:6px 0;
    color:#555;
    font-size:14px;
}

/* back */
.back{
    display:inline-block;
    margin-bottom:20px;
    color:#6b5427;
    text-decoration:none;
    font-weight:bold;
}

/* pagination */
.pagination{
    margin-top:35px;
    text-align:center;
}

.pagination a{
    display:inline-block;
    padding:8px 14px;
    margin:0 4px;
    border-radius:6px;
    background:#6b5427;
    color:#fff;
    text-decoration:none;
    font-size:14px;
}

.pagination a.disabled{
    background:#ccc;
    pointer-events:none;
}

/* responsive */
@media(max-width:992px){
    .grid{grid-template-columns:repeat(2,1fr);}
}
@media(max-width:600px){
    .grid{grid-template-columns:1fr;}
}
</style>
</head>

<body>

<div class="container">

<a href="index.php" class="back">← Back to Categories</a>

<h2><?php echo $type; ?> Lawyers</h2>

<div class="grid">

<?php if(mysqli_num_rows($res) > 0): ?>
    <?php while($row = mysqli_fetch_assoc($res)): ?>
        <div class="card">
            <h3><?php echo htmlspecialchars($row['full_name']); ?></h3>
            <p><b>Experience:</b> <?php echo $row['experience_years']; ?> Years</p>
            <p><b>Total Cases:</b> <?php echo $row['total_cases']; ?></p>
            <p><b>Won Cases:</b> <?php echo $row['won_cases']; ?></p>
            <p><b>Pending:</b> <?php echo $row['pending_cases']; ?></p>
            <p><b>Email</b> <?php echo $row['email']; ?></p>
            <p><b>Contact number</b> <?php echo $row['phone']; ?></p>
            <a href="appo.php?lawyer_id=<?php echo $row['id']; ?>"
           style="
              display:inline-block;
              margin-top:14px;
              padding:9px 16px;
              background:#6b5427;
              color:#fff;
              border-radius:6px;
              text-decoration:none;
              font-size:14px;
           ">
           Book Appointment
        </a>
        <a href="report_lawyer.php?lawyer_id=<?php echo $row['id']; ?>"
   style="
      display:inline-block;
      margin-top:10px;
      padding:8px 14px;
      background:#dc3545;
      color:#fff;
      border-radius:6px;
      text-decoration:none;
      font-size:13px;
   ">
   🚨 Report Lawyer
</a>

        </div>
    <?php endwhile; ?>
<?php else: ?>
    <p style="grid-column:1/-1;text-align:center;color:#777;">
        No lawyers available in this category.
    </p>
<?php endif; ?>

</div>

<!-- PAGINATION -->
<?php if($total_pages > 1): ?>
<div class="pagination">

    <a class="<?php echo ($page<=1)?'disabled':''; ?>"
       href="?type=<?php echo $type; ?>&page=<?php echo $page-1; ?>">
       Prev
    </a>

    <?php for($i=1;$i<=$total_pages;$i++): ?>
        <a class="<?php echo ($i==$page)?'disabled':''; ?>"
           href="?type=<?php echo $type; ?>&page=<?php echo $i; ?>">
           <?php echo $i; ?>
        </a>
    <?php endfor; ?>

    <a class="<?php echo ($page>=$total_pages)?'disabled':''; ?>"
       href="?type=<?php echo $type; ?>&page=<?php echo $page+1; ?>">
       Next
    </a>

</div>
<?php endif; ?>

</div>
</body>
</html>
