<?php 
session_start();
include("db.php");

$error = "";

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    $password = md5($_POST['password']); // MD5 match

    $sql = "SELECT * FROM users 
            WHERE email='$email' AND password='$password'";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['name'];
        $_SESSION['role'] = $row['role'];

        if($row['role'] == 'admin'){
            header("Location: admin/dashboard.php");
        } else {
            header("Location: student/dashboard.php");
        }
        exit();

    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login - CodePortal</title>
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
    font-family: 'Segoe UI', sans-serif;
}

.glass-card{
    backdrop-filter: blur(15px);
    background: rgba(255,255,255,0.15);
    border-radius:20px;
    padding:40px;
    width:380px;
    box-shadow:0 8px 32px rgba(0,0,0,0.2);
    color:white;
}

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

.btn-login{
    background:#20c997;
    border:none;
    border-radius:10px;
}

.btn-login:hover{
    background:#17a589;
}

.btn-register{
    border-radius:10px;
}
</style>
</head>

<body>

<div class="circle circle1"></div>
<div class="circle circle2"></div>

<div class="glass-card text-center">

    <h3 class="mb-4">💻 CodePortal Login</h3>

    <?php if($error != ""){ ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">

        <div class="mb-3">
            <input type="email" name="email" class="form-control"
            placeholder="Enter Email" required>
        </div>

        <div class="mb-3">
            <input type="password" name="password"
            class="form-control"
            placeholder="Enter Password" required>
        </div>

        <button type="submit" name="login"
        class="btn btn-login w-100 text-white mb-3">
            Login
        </button>

    </form>

    <div class="text-center">
        <p class="mb-2">New Student?</p>
        <a href="register.php"
        class="btn btn-outline-light btn-register w-100">
            Create Account
        </a>
    </div>

</div>

</body>
</html>
