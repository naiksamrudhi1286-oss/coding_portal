<?php
session_start();
include("../db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != "student"){
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$result = mysqli_query($conn, "
    SELECT problems.title, submissions.status
    FROM submissions
    JOIN problems ON submissions.problem_id = problems.id
    WHERE submissions.user_id = $user_id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Submissions</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/style.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-lg p-4">

        <div class="d-flex justify-content-between mb-4">
            <h3>📄 My Submissions</h3>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </div>

        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Problem</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>

            <?php while($row = mysqli_fetch_assoc($result)) { ?>

                <tr>
                    <td><?php echo $row['title']; ?></td>
                    <td>
                        <span class="badge bg-success">
                            <?php echo $row['status']; ?>
                        </span>
                    </td>
                </tr>

            <?php } ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>
