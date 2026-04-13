<?php
session_start();
include("../config.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];

$user = mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM user WHERE uid='$id'"));

if(!$user){
    echo "User not found";
    exit;
}

// UPDATE USER
if(isset($_POST['update'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    mysqli_query($con,"
    UPDATE user 
    SET uname='$name', uemail='$email', role='$role' 
    WHERE uid='$id'
    ");

    header("Location: users.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit User</title>
<link rel="stylesheet" href="../css/bootstrap.min.css">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

</head>

<body>

<div class="container mt-5">

    <h3>Edit User</h3>

    <form method="post">

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo $user['uname']; ?>" class="form-control">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?php echo $user['uemail']; ?>" class="form-control">
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="user" <?php if($user['role']=='user') echo 'selected'; ?>>User</option>
                <option value="agent" <?php if($user['role']=='agent') echo 'selected'; ?>>Agent</option>
                <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>Admin</option>
            </select>
        </div>

        <button name="update" class="btn btn-success">Update User</button>

    </form>

</div>

</body>
</html>