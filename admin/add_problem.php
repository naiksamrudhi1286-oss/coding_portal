<?php
session_start();
include("../db.php");

if($_SESSION['role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['add_problem'])){

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $difficulty = mysqli_real_escape_string($conn, $_POST['difficulty']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);

    $sql = "INSERT INTO problems (title, difficulty, description)
            VALUES ('$title','$difficulty','$description')";

    mysqli_query($conn, $sql);
    $success = "Problem Added Successfully!";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Problem</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#0f172a;
    color:white;
    font-family:'Segoe UI';
}

.card-dark{
    background:#1e293b;
    border-radius:15px;
    padding:30px;
}

.btn-custom{
    background:#22c55e;
    border:none;
}
</style>
</head>

<body class="p-5">

<div class="container">
    <div class="card-dark">

        <h3 class="mb-4">➕ Add New Problem</h3>

        <?php if(isset($success)){ ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php } ?>

        <form method="POST">

            <div class="mb-3">
                <label>Problem Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Difficulty</label>
                <select name="difficulty" class="form-control">
                    <option>Easy</option>
                    <option>Medium</option>
                    <option>Hard</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="5" required></textarea>
            </div>

            <button type="submit" name="add_problem" class="btn btn-custom text-white">
                Add Problem
            </button>

        </form>

    </div>
</div>

</body>
</html>
