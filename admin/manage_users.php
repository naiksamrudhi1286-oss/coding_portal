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
        SELECT * FROM users 
        WHERE name LIKE '%$search%' OR email LIKE '%$search%'
        ORDER BY id DESC
    ");
} else {
    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
}

/* ❌ DELETE USER */
if(isset($_GET['delete'])){
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$delete_id");
    header("Location: manage_users.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/style.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-lg p-4">

        <!-- HEADER -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3>👥 Manage Users</h3>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </div>

        <!-- SEARCH BAR -->
        <form method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search by name or email" value="<?php echo $search; ?>">
                <button class="btn btn-primary">Search</button>
            </div>
        </form>

        <!-- USERS TABLE -->
        <div class="table-responsive">
            <table class="table table-bordered table-hover">

                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($result)) { ?>

                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['name']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td>
                            <?php
                            if($row['role'] == "admin"){
                                echo "<span class='badge bg-danger'>Admin</span>";
                            } else {
                                echo "<span class='badge bg-success'>Student</span>";
                            }
                            ?>
                        </td>
                        <td>
                            <?php if($row['role'] != "admin"){ ?>
                                <a href="?delete=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this user?')">
                                   Delete
                                </a>
                            <?php } else { ?>
                                <span class="text-muted">Protected</span>
                            <?php } ?>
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
