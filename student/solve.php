<?php
session_start();
include("../db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != "student"){
    header("Location: ../login.php");
    exit();
}

$problem_id = $_GET['id'];
$problem = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM problems WHERE id=$problem_id"));

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $code = $_POST['code'];
    $user_id = $_SESSION['user_id'];
    $status = "Accepted";

    mysqli_query($conn, "INSERT INTO submissions (user_id, problem_id, code, status)
                         VALUES ('$user_id', '$problem_id', '$code', '$status')");

    header("Location: my_submissions.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Solve Problem</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/style.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-lg p-4">

        <h3 class="mb-3"><?php echo $problem['title']; ?></h3>
        <p><strong>Language:</strong> <?php echo $problem['language']; ?></p>
        <p><strong>Difficulty:</strong> <?php echo $problem['difficulty']; ?></p>
        <hr>

        <form method="POST">

            <div class="mb-3">
                <label class="form-label">Enter Your Code</label>
                <textarea name="code" class="form-control" rows="10" required></textarea>
            </div>

            <button type="submit" class="btn btn-success">Submit Solution</button>
            <a href="problems.php" class="btn btn-secondary">Back</a>

        </form>

    </div>

</div>

</body>
</html>
