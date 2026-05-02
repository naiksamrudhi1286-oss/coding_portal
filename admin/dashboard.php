<?php
session_start();
include("../db.php");

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

$current_page = basename($_SERVER['PHP_SELF']);
$username = $_SESSION['username'];

// ===== Dynamic Counts =====
$userCount = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) as total FROM users WHERE role='student'")
)['total'];

$problemCount = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) as total FROM problems")
)['total'];

$submissionCount = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT COUNT(*) as total FROM submissions")
)['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    margin:0;
    font-family:'Segoe UI', sans-serif;
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:white;
}

/* ===== Layout ===== */
.wrapper{
    display:flex;
    height:100vh;
}

/* ===== Sidebar ===== */
.sidebar{
    width:250px;
    transition:0.4s;
    background:#111827;
    padding-top:20px;
}

.sidebar.collapsed{
    width:70px;
}

.sidebar h4{
    text-align:center;
    margin-bottom:30px;
    color:#20c997;
}

.sidebar.collapsed h4{
    display:none;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:12px;
    color:#cbd5e1;
    padding:12px 20px;
    text-decoration:none;
    transition:0.3s;
    font-size:15px;
}

.sidebar a:hover{
    background:#1f2937;
    color:white;
}

.sidebar a.active{
    background:#20c997;
    color:black;
    font-weight:600;
}

.sidebar.collapsed span{
    display:none;
}

/* ===== Main Area ===== */
.content{
    flex:1;
    display:flex;
    flex-direction:column;
}

/* ===== Top Bar ===== */
.topbar{
    padding:15px 30px;
    background:#111827;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.toggle-btn{
    background:#20c997;
    border:none;
    color:black;
    padding:6px 12px;
    border-radius:6px;
    font-weight:600;
}

.admin-badge{
    background:#20c997;
    padding:6px 12px;
    border-radius:20px;
    color:black;
    font-size:14px;
}

/* ===== Dashboard Area ===== */
.dashboard{
    padding:40px;
}

.card-box{
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
    border-radius:15px;
    padding:30px;
    text-align:center;
    transition:0.3s;
}

.card-box:hover{
    transform:translateY(-5px);
    background:rgba(255,255,255,0.12);
}

.card-box h3{
    font-size:32px;
    font-weight:bold;
}

.card-box p{
    margin:0;
    opacity:0.8;
}
</style>
</head>

<body>

<div class="wrapper">

    <!-- Sidebar -->
    <div id="sidebar" class="sidebar">

        <h4>⚙ Admin</h4>

        <a href="dashboard.php"
           class="<?php if($current_page=='dashboard.php') echo 'active'; ?>">
           🏠 <span>Dashboard</span>
        </a>

        <a href="add_problem.php"
        class="<?php if($current_page=='add_problem.php') echo 'active'; ?>">
           ➕<span>Add_problem</span>
        </a>

        <a href="manage_users.php"
           class="<?php if($current_page=='manage_users.php') echo 'active'; ?>">
           👥 <span>Manage Users</span>
        </a>

        <a href="manage_problems.php"
           class="<?php if($current_page=='manage_problems.php') echo 'active'; ?>">
           📚 <span>Manage Problems</span>
        </a>

        <a href="view_submissions.php"
           class="<?php if($current_page=='view_submissions.php') echo 'active'; ?>">
           📄 <span>Submissions</span>
        </a>

        <a href="performance.php"
        class="<?php if($current_page=='performance.php') echo 'active'; ?>">
           📊 <span>Performance</span>
        </a>

        <a href="../logout.php">
           🚪 <span>Logout</span>
        </a>

    </div>

    <!-- Main -->
    <div class="content">

        <!-- Top Bar -->
        <div class="topbar">
            <button class="toggle-btn" onclick="toggleSidebar()">☰</button>
            <div>
                Welcome, <?php echo $username; ?> 
                <span class="admin-badge">ADMIN</span>
            </div>
        </div>

        <!-- Dashboard -->
        <div class="dashboard">

            <div class="row">

                <div class="col-md-4 mb-4">
                    <div class="card-box">
                        <h3><?php echo $userCount; ?></h3>
                        <p>Total Students</p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card-box">
                        <h3><?php echo $problemCount; ?></h3>
                        <p>Total Problems</p>
                    </div>
                </div>

                <div class="col-md-4 mb-4">
                    <div class="card-box">
                        <h3><?php echo $submissionCount; ?></h3>
                        <p>Total Submissions</p>
                    </div>
                </div>

            </div>

        </div>

    </div>

</div>

<script>
function toggleSidebar(){
    document.getElementById("sidebar").classList.toggle("collapsed");
}
</script>

</body>
</html>
