<?php
session_start();
include("../db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../login.php");
    exit();
}

/* 🔍 SEARCH */
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $result = mysqli_query($conn, "
        SELECT * FROM problems
        WHERE title LIKE '%$search%'
        ORDER BY id DESC
    ");
} else {
    $result = mysqli_query($conn, "SELECT * FROM problems ORDER BY id DESC");
}

/* ❌ DELETE PROBLEM */
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM problems WHERE id=$delete_id");
    header("Location: manage_problems.php");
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
            <h3>📚 Manage Problems</h3>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </div>

        <!-- SEARCH -->
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" 
                       name="search" 
                       class="form-control" 
                       placeholder="Search by problem title"
                       value="<?php echo $search; ?>">
                <button class="btn btn-primary">Search</button>
            </div>
        </form>

        <!-- TABLE -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Language</th>
                        <th>Difficulty</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['title']; ?></td>

                        <td>
                            <span class="badge bg-info">
                                <?php echo $row['language']; ?>
                            </span>
                        </td>

                        <td>
                            <?php
                            if($row['difficulty']=="Easy"){
                                echo "<span class='badge bg-success'>Easy</span>";
                            } elseif($row['difficulty']=="Medium"){
                                echo "<span class='badge bg-warning text-dark'>Medium</span>";
                            } else {
                                echo "<span class='badge bg-danger'>Hard</span>";
                            }
                            ?>
                        </td>

                        <td>
                            <a href="?delete=<?php echo $row['id']; ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this problem?')">
                               Delete
                            </a>
                        </td>
                    </tr>

                <?php } ?>

                </tbody>

            </table>
        </div>

    </div>

</div>

</body>
</html>
