<?php
session_start();
include("../config.php");

// Redirect if already logged in
if(isset($_SESSION['admin'])){
    header("Location: index.php");
    exit;
}

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = mysqli_query($con,"SELECT * FROM admin WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($query) > 0){
        $_SESSION['admin'] = $email;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


<link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="../css/bootstrap-slider.css">
<link rel="stylesheet" type="text/css" href="../css/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="../css/layerslider.css">
<link rel="stylesheet" type="text/css" href="../css/color.css">
<link rel="stylesheet" type="text/css" href="../css/owl.carousel.min.css">
<link rel="stylesheet" type="text/css" href="../css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="../fonts/flaticon/flaticon.css">
<link rel="stylesheet" type="text/css" href="../css/style.css">

<style>

/* BACKGROUND */
body{
    background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)),
    url('../images/banner/04.jpg');
    background-size: cover;
    background-position: center;
    height:100vh;
}

/* CENTER */
.login-wrapper{
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

/* GLASS CARD */
.login-card{
    width:100%;
    max-width:420px;
    padding:40px;
    border-radius:15px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.3);
    color:white;
    animation: fadeIn 0.6s ease;
}

/* TITLE */
.login-title{
    text-align:center;
    margin-bottom:25px;
    font-weight:600;
}

/* INPUT */
.form-control{
    height:45px;
    border-radius:8px;
}

/* BUTTON */
.btn-login{
    width:100%;
    height:45px;
    border-radius:8px;
    font-weight:bold;
}

/* PASSWORD TOGGLE */
.password-wrapper{
    position:relative;
}

.password-wrapper i{
    position:absolute;
    right:15px;
    top:13px;
    cursor:pointer;
    color:#333;
}

/* REMEMBER */
.remember{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:15px;
    font-size:14px;
}

/* ANIMATION */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

/* ERROR */
.alert{
    font-size:14px;
}

</style>

</head>

<body>

<?php include("../include/header.php"); ?>

<div class="login-wrapper">

    <div class="login-card">

        <h3 class="login-title">Admin Panel Login</h3>

        <?php if(isset($error)){ ?>
            <div class="alert alert-danger text-center">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <form method="post">

            <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="Email address" required>
            </div>

            <div class="form-group password-wrapper">
                <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                <i class="fa fa-eye" onclick="togglePassword()"></i>
            </div>

            <div class="remember">
                <label>
                    <input type="checkbox"> Remember me
                </label>
                <a href="#" style="color:#fff;">Forgot?</a>
            </div>

            <button name="login" class="btn btn-primary btn-login">
                Login
            </button>

        </form>

    </div>

</div>

<?php include("../include/footer.php"); ?>

<script src="../js/jquery.min.js"></script>
<script src="../js/bootstrap.min.js"></script>

<script>
// SHOW/HIDE PASSWORD
function togglePassword(){
    var pass = document.getElementById("password");
    if(pass.type === "password"){
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}
</script>

</body>
</html>