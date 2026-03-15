<?php
if (!isset($conn)) {
    include "conn.php";
}
?>

<?php
/* MONTHLY REPORT COUNT */
$reportCount = 0;
$q = mysqli_query($conn,
"SELECT COUNT(*) AS total
 FROM lawyer_reports
 WHERE MONTH(created_at) = MONTH(CURRENT_DATE())
   AND YEAR(created_at) = YEAR(CURRENT_DATE())"
);
if ($q) {
    $r = mysqli_fetch_assoc($q);
    $reportCount = $r['total'];
}
?>

<style>
#sidebar{
    width:230px;
    background:#2d2d2d;
    height:100vh;
    position:fixed;
    left:-230px;
    top:0;
    color:#fff;
    padding-top:20px;
    overflow-y:auto;
    transition:0.3s;
    z-index:200;
}

#overlay{
    display:none;
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,0.4);
    z-index:150;
}

.sidebar a, .dropdown-btn{
    display:block;
    padding:12px 20px;
    color:#fff;
    text-decoration:none;
    cursor:pointer;
}
.sidebar a:hover, .dropdown-btn:hover{
    background:#444;
}

.dropdown-container{
    display:none;
    background:#3b3b3b;
    padding-left:20px;
}

.badge{
    background:red;
    color:white;
    padding:2px 6px;
    border-radius:50%;
    font-size:12px;
    float:right;
}
.open-btn{
    background:#6b5427;
    color:#fff;
    padding:10px 15px;
    border:none;
    cursor:pointer;
    position:fixed;
    top:10px;left:10px;
    border-radius:6px;
    z-index:300;
}
</style>

<button class="open-btn" onclick="openSidebar()">☰ Menu</button>
<div id="overlay" onclick="closeSidebar()"></div>

<div class="sidebar" id="sidebar">
<h2 style="text-align:center;">Admin</h2>

<a href="admin_panel.php">Dashboard</a>

<button class="dropdown-btn">Users ▼</button>
<div class="dropdown-container">
    <a href="admin_panel.php">Pending Users</a>
    <a href="all_users.php">All Users</a>
</div>

<button class="dropdown-btn">Lawyers ▼</button>
<div class="dropdown-container">
    <a href="lawyers_list.php">All Lawyers</a>
     <a href="email_center.php">All emails</a>
    
    <a href="lawyers_pending.php">Pending Lawyers</a>

    <a href="admin_view_reports.php">
        Lawyer Reports
        <?php if($reportCount > 0): ?>
            <span class="badge"><?= $reportCount ?></span>
        <?php endif; ?>
    </a>
</div>

<a href="change_password.php">Change Password</a>
</div>

<script>
function openSidebar(){
    sidebar.style.left="0";
    overlay.style.display="block";
    document.body.classList.add("sidebar-open");
}
function closeSidebar(){
    sidebar.style.left="-230px";
    overlay.style.display="none";
    document.body.classList.remove("sidebar-open");
}

document.querySelectorAll(".dropdown-btn").forEach(btn=>{
    btn.onclick=()=> {
        let d = btn.nextElementSibling;
        d.style.display = d.style.display==="block"?"none":"block";
    }
});
</script>
