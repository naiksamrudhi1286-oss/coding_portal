<?php
session_start();
include("../db.php");

$result = mysqli_query($conn,"
    SELECT users.name, COUNT(DISTINCT submissions.problem_id) as solved_count
    FROM users
    LEFT JOIN submissions 
        ON users.id = submissions.user_id 
        AND submissions.status='Accepted'
    WHERE users.role='student'
    GROUP BY users.id
    ORDER BY solved_count DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Leaderboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/style.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow p-4">

<h3 class="text-center text-warning">🏆 Leaderboard</h3>

<table class="table table-striped mt-3">
<thead class="table-dark">
<tr>
    <th>Rank</th>
    <th>Name</th>
    <th>Solved</th>
</tr>
</thead>

<tbody>
<?php 
$rank=1;
while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
    <td><?php echo $rank++; ?></td>
    <td><?php echo $row['name']; ?></td>
    <td><?php echo $row['solved_count']; ?></td>
</tr>
<?php } ?>
</tbody>
</table>

<a href="dashboard.php" class="btn btn-secondary">⬅ Back</a>

</div>
</div>

</body>
</html>
