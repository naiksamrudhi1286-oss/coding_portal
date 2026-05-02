<?php
session_start();
include("../db.php");

// Reject / Accept Action
if(isset($_GET['action']) && isset($_GET['id'])){
    $id = $_GET['id'];
    $action = $_GET['action'];

    if($action == "accept"){
        mysqli_query($conn, "UPDATE submissions SET status='Accepted' WHERE id='$id'");
    }

    if($action == "reject"){
        mysqli_query($conn, "UPDATE submissions SET status='Rejected' WHERE id='$id'");
    }

    header("Location: view_submissions.php");
    exit();
}

// Fetch Data
$query = "SELECT s.*, u.name as student_name, p.title 
          FROM submissions s
          JOIN users u ON s.user_id = u.id
          JOIN problems p ON s.problem_id = p.id
          ORDER BY s.id DESC";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>All Submissions</title>

<style>
/* Background */
body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f2027, #2c5364);
}

/* Main Card */
.container{
    width:85%;
    margin:50px auto;
    background:#ffffff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

/* Heading */
h2{
    margin-bottom:20px;
    color:#333;
}

/* Search Bar */
.search-box{
    display:flex;
    gap:10px;
    margin-bottom:20px;
}

.search-box input{
    flex:1;
    padding:10px;
    border-radius:8px;
    border:1px solid #ddd;
}

.search-box button{
    background:#20c997;
    border:none;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    cursor:pointer;
}

/* Table */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1c1f23;
    color:white;
    padding:12px;
    text-align:left;
}

td{
    padding:12px;
    border-bottom:1px solid #eee;
}

/* Status Badge */
.badge{
    padding:5px 10px;
    border-radius:8px;
    font-size:12px;
    color:white;
}

.accepted{
    background:#28a745;
}

.rejected{
    background:#dc3545;
}

.pending{
    background:#6c757d;
}

/* Buttons */
.btn{
    padding:6px 12px;
    border-radius:6px;
    text-decoration:none;
    color:white;
    font-size:12px;
}

.btn-view{
    background:#17a2b8;
}

.btn-accept{
    background:#28a745;
}

.btn-reject{
    background:#dc3545;
}

/* Back Button */
.back-btn{
    float:right;
    background:#6c757d;
    padding:8px 14px;
    border-radius:8px;
    color:white;
    text-decoration:none;
}
</style>

</head>
<body>

<div class="container">
    <div class="search-box">
    <input type="text" placeholder="Search by student or problem title">
    <button>Search</button>
</div>

<h2>📄 All Submissions</h2>

<table>
<tr>
    <th>ID</th>
    <th>Student</th>
    <th>Problem</th>
    <th>Language</th>
    <th>Status</th>
    <th>Code</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['student_name']; ?></td>
    <td><?php echo $row['title']; ?></td>
    <td><?php echo $row['language']; ?></td>

    <td>
        <?php 
        $status = $row['status'];
        if($status == "Accepted"){
            echo "<span class='badge accepted'>Accepted</span>";
        }elseif($status == "Rejected"){
            echo "<span class='badge rejected'>Rejected</span>";
        }else{
            echo "<span class='badge pending'>Pending</span>";
        }
        ?>
    </td>

    <td>
        <a href="view_code.php?id=<?php echo $row['id']; ?>" class="btn btn-view">View Code</a>
    </td>

    <td>
        <a href="?action=accept&id=<?php echo $row['id']; ?>" class="btn btn-accept">Accept</a>
        <a href="?action=reject&id=<?php echo $row['id']; ?>" class="btn btn-reject">Reject</a>
    </td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>