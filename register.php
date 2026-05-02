<?php
session_start();
include("db.php");

if(isset($_POST['register'])){

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); // same as login

    // Insert user
    $sql = "INSERT INTO users (name,email,password,role) 
            VALUES ('$name','$email','$password','student')";

    if(mysqli_query($conn,$sql)){

        // 🔥 SESSION SET KARNA VERY IMPORTANT
        $_SESSION['user_id'] = mysqli_insert_id($conn);
        $_SESSION['username'] = $name;
        $_SESSION['role'] = "student";

        header("Location: student/dashboard.php");
        exit();
    }
}
?>


<!DOCTYPE html>
<html>
<head>
<title>Register - CodePortal</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    height:100vh;
    background: linear-gradient(135deg,#667eea,#764ba2);
    display:flex;
    justify-content:center;
    align-items:center;
    overflow:hidden;
    font-family:'Segoe UI', sans-serif;
}

/* Glass Card */
.glass-card{
    backdrop-filter: blur(15px);
    background: rgba(255,255,255,0.15);
    border-radius:20px;
    padding:40px;
    width:400px;
    box-shadow:0 8px 32px rgba(0,0,0,0.2);
    color:white;
}

/* Background circles */
.circle{
    position:absolute;
    border-radius:50%;
    background:rgba(255,255,255,0.15);
}
.circle1{
    width:250px;
    height:250px;
    top:10%;
    left:10%;
}
.circle2{
    width:300px;
    height:300px;
    bottom:10%;
    right:10%;
}

input{
    border-radius:10px !important;
}

.btn-register{
    background:#20c997;
    border:none;
    border-radius:10px;
}

.btn-register:hover{
    background:#17a589;
}
</style>
</head>

<body>

<div class="circle circle1"></div>
<div class="circle circle2"></div>

<div class="glass-card text-center">

    <h3 class="mb-4">📝 Create Account</h3>

    <?php if(isset($error)){ ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
        </div>

        <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
        </div>

        <div class="mb-3">
            <input type="password" name="confirm" id="confirm" class="form-control" placeholder="Confirm Password" required>
        </div>

        <button type="submit" name="register" class="btn btn-register w-100 text-white mb-3">
            Register
        </button>
    </form>

    <div class="text-center">
        <p class="mb-2">Already have an account?</p>
        <a href="login.php" class="btn btn-outline-light w-100">
            Login Here
        </a>
    </div>

</div>

</body>
</html>
