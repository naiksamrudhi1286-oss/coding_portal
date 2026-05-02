<nav class="navbar navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="#">Coding Judge Portal</a>
    <span class="text-white">
        <?php echo $_SESSION['user']['name']; ?>
    </span>
    <a href="../logout.php" class="btn btn-danger btn-sm">Logout</a>
</nav>
