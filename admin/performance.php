<?php
session_start();
include("../db.php");

if($_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

$total_students = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM users WHERE role='student'"))['total'];
$total_problems = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM problems"))['total'];
$total_submissions = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM submissions"))['total'];
$total_accepted = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM submissions WHERE status='Accepted'"))['total'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Performance</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0f172a;
    color:white;
    font-family:'Segoe UI';
}

.card-stat{
    background:#1e293b;
    border-radius:15px;
    padding:30px;
    text-align:center;
}
.number{
    font-size:40px;
    font-weight:bold;
}
</style>
</head>

<body class="p-5">

<div class="container">
    <h3 class="mb-4">📊 System Performance</h3>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="card-stat">
                <div class="number"><?php echo $total_students; ?></div>
                Students
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat">
                <div class="number"><?php echo $total_problems; ?></div>
                Problems
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat">
                <div class="number"><?php echo $total_submissions; ?></div>
                Submissions
            </div>
        </div>

        <div class="col-md-3">
            <div class="card-stat">
                <div class="number"><?php echo $total_accepted; ?></div>
                Accepted
            </div>
        </div>

    </div>
</div>

</body>
</html>
