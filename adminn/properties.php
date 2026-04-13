<?php
session_start();
include("../config.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

// DELETE PROPERTY
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($con,"DELETE FROM property WHERE pid='$id'");
    header("Location: properties.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Manage Properties</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


<link rel="stylesheet" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../css/style.css">

<style>

/* SIDEBAR */
.sidebar{
    position:fixed;
    width:230px;
    height:100%;
    background:#111;
    color:white;
}

.sidebar a{
    display:block;
    color:#ccc;
    padding:15px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#007bff;
    color:white;
}

/* MAIN */
.main{
    margin-left:230px;
    padding:30px;
}

/* TABLE CARD */
.card-box{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.table th{
    background:#111;
    color:white;
}

/* BUTTONS */
.btn-delete{
    background:red;
    color:white;
}

.btn-edit{
    background:#17a2b8;
    color:white;
}

/* MOBILE CARD STYLE */
@media(max-width:768px){

    .sidebar{
        position:relative;
        width:100%;
        height:auto;
    }

    .main{
        margin-left:0;
        padding:15px;
    }

    table thead{
        display:none;
    }

    table, table tbody, table tr, table td{
        display:block;
        width:100%;
    }

    table tr{
        margin-bottom:15px;
        background:#fff;
        border-radius:8px;
        padding:10px;
        box-shadow:0 0 10px rgba(0,0,0,0.05);
    }

    table td{
        text-align:left;
        padding:8px;
        position:relative;
    }

    table td::before{
        content: attr(data-label);
        font-weight:bold;
        display:block;
        margin-bottom:5px;
        color:#555;
    }

}

</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center py-3">Admin</h4>
    <a href="index.php">Dashboard</a>
    <a href="properties.php" style="background:#007bff;color:white;">Properties</a>
    <a href="users.php">Users</a>
    <a href="payments.php">Payments</a>
    <a href="../index.php">View Site</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <h2 class="mb-4">All Properties</h2>

    <div class="card-box">

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Price</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>City</th>
                    <th>Availability</th>
                    <th>Action</th>

                </tr>
            </thead>

            <tbody>

            <?php
            $query = mysqli_query($con,"SELECT * FROM property ORDER BY pid DESC");

            while($row = mysqli_fetch_assoc($query)){
            ?>

                <tr>
                    <td><?php echo $row['pid']; ?></td>

                    <td>
                        <img src="../admin/property/<?php echo $row['pimage']; ?>" width="80">
                    </td>

                    <td><?php echo $row['title']; ?></td>

                    <td>$<?php echo number_format($row['price']); ?></td>

                    <td><?php echo $row['type']; ?></td>

                    <td><?php echo $row['stype']; ?></td>

                    <td><?php echo $row['city']; ?></td>
                    <td><?php echo $row['payment_status']; ?></td>

                    <td>
                        <a href="edit_property.php?pid=<?php echo $row['pid']; ?>" class="btn btn-edit btn-sm">Edit</a>

                        <a href="?delete=<?php echo $row['pid']; ?>" 
                        onclick="return confirm('Delete this property?')" 
                        class="btn btn-delete btn-sm">
                        Delete
                        </a>
                    </td>
                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>