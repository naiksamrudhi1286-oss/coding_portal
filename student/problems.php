<?php
session_start();
include("../db.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Filters
$search = $_GET['search'] ?? '';
$difficulty = $_GET['difficulty'] ?? '';
$language = $_GET['language'] ?? '';

$query = "SELECT * FROM problems WHERE 1";

if ($search != '') {
    $query .= " AND title LIKE '%$search%'";
}

if ($difficulty != '') {
    $query .= " AND difficulty='$difficulty'";
}

if ($language != '') {
    $query .= " AND language='$language'";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Problems</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
 body{
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0a0a0a, #111111);
    color:#ffffff;
}


.glass{
    background: rgba(255,255,255,0.15);
    backdrop-filter: blur(15px);
    border-radius:20px;
    padding:30px;
    box-shadow:0 8px 32px rgba(0,0,0,0.2);
}

.problem-card{
    background:white;
    border-radius:15px;
    padding:20px;
    transition:0.3s;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.problem-card:hover{
    transform: translateY(-5px);
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.badge-easy{background:#28a745;}
.badge-medium{background:#ffc107;color:black;}
.badge-hard{background:#dc3545;}
</style>
</head>

<body>

<div class="container mt-5">
<div class="glass">

<h2 class="text-white mb-4">📚 Problem List</h2>

<!-- Filters -->
<form method="GET" class="row mb-4">
    <div class="col-md-4">
        <input type="text" name="search" class="form-control" 
        placeholder="Search by title" value="<?= $search ?>">
    </div>

    <div class="col-md-3">
        <select name="difficulty" class="form-select">
            <option value="">All Difficulty</option>
            <option value="Easy">Easy</option>
            <option value="Medium">Medium</option>
            <option value="Hard">Hard</option>
        </select>
    </div>

    <div class="col-md-3">
        <select name="language" class="form-select">
            <option value="">All Language</option>
            <option value="C">C</option>
            <option value="C++">C++</option>
            <option value="Python">Python</option>
            <option value="Java">Java</option>
        </select>
    </div>

    <div class="col-md-2">
        <button class="btn btn-dark w-100">Filter</button>
    </div>
</form>

<div class="row">

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<div class="col-md-4 mb-4">
<div class="problem-card">

<h5><?= $row['title'] ?></h5>

<p class="text-muted small">
<?= substr($row['description'],0,100) ?>...
</p>

<!-- Difficulty -->
<?php
if($row['difficulty']=="Easy")
    echo "<span class='badge badge-easy'>Easy</span>";
elseif($row['difficulty']=="Medium")
    echo "<span class='badge badge-medium'>Medium</span>";
else
    echo "<span class='badge badge-hard'>Hard</span>";
?>

<!-- Language -->
<span class="badge bg-info"><?= $row['language'] ?></span>

<br><br>

<!-- Solved Status -->
<?php
$check = mysqli_query($conn,
"SELECT * FROM submissions 
WHERE user_id='$user_id' 
AND problem_id='".$row['id']."' 
AND status='Accepted'");

if(mysqli_num_rows($check)>0)
    echo "<span class='badge bg-success'>✔ Solved</span>";
else
    echo "<span class='badge bg-secondary'>Unsolved</span>";
?>

<br><br>

<a href="solve.php?id=<?= $row['id'] ?>" 
class="btn btn-primary btn-sm w-100">
Solve Problem
</a>

</div>
</div>

<?php } ?>

</div>

<a href="dashboard.php" class="btn btn-light mt-3">⬅ Back</a>

</div>
</div>

</body>
</html>
