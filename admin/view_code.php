<?php
include("../db.php");

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = $_GET['id'];

// Fetch submission
$query = "SELECT s.code, u.name, p.title 
          FROM submissions s
          JOIN users u ON s.user_id = u.id
          JOIN problems p ON s.problem_id = p.id
          WHERE s.id = $id";

$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    die("No Code Found");
}

$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Code</title>

    <style>
        body {
            background: #111;
            color: #fff;
            font-family: monospace;
            padding: 40px;
        }

        .container {
            background: #1e1e1e;
            padding: 20px;
            border-radius: 10px;
        }

        h2 {
            margin-bottom: 10px;
        }

        pre {
            background: #000;
            padding: 15px;
            border-radius: 8px;
            overflow-x: auto;
            color: #00ff9d;
        }

        .back {
            margin-top: 20px;
            display: inline-block;
            padding: 8px 15px;
            background: #00c896;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
        }

        .back:hover {
            background: #00a67d;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>👤 Student: <?php echo $row['name']; ?></h2>
    <h3>📌 Problem: <?php echo $row['title']; ?></h3>

    <h3>💻 Code:</h3>

    <pre><?php echo htmlspecialchars($row['code']); ?></pre>

    <a href="view_submissions.php" class="back">⬅ Back</a>
</div>

</body>
</html>