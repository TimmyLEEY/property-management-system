<?php
session_start();
include("../config.php");

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$admin_email = $_SESSION['admin'];

// DELETE USER (SAFE)
// DISABLE USER
if (isset($_GET['disable'])) {
    $id = intval($_GET['disable']);

    $check = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM user WHERE uid='$id'"));

    if ($check && $check['uemail'] != $_SESSION['admin']) {
        mysqli_query($con, "UPDATE user SET status='disabled' WHERE uid='$id'");
    }

    header("Location: users.php");
    exit;
}

// ENABLE USER
if (isset($_GET['enable'])) {
    $id = intval($_GET['enable']);

    $check = mysqli_fetch_assoc(mysqli_query($con, "SELECT * FROM user WHERE uid='$id'"));

    if ($check && $check['uemail'] != $_SESSION['admin']) {
        mysqli_query($con, "UPDATE user SET status='active' WHERE uid='$id'");
    }

    header("Location: users.php");
    exit;
}

// SEARCH + FILTER
$search = $_GET['search'] ?? '';
$filter = $_GET['type'] ?? '';

$where = "WHERE 1";

if ($search) {
    $where .= " AND (uname LIKE '%$search%' OR uemail LIKE '%$search%')";
}

if ($filter) {
    $where .= " AND utype='$filter'";
}

$query = mysqli_query($con, "SELECT * FROM user $where ORDER BY uid DESC");
?>

<!DOCTYPE html>
<html>

<head>

    <title>Manage Users</title>
    

    <link rel="stylesheet" href="../css/bootstrap.min.css">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    <style>
        /* SIDEBAR */
        .sidebar {
            position: fixed;
            width: 230px;
            height: 100%;
            background: #111;
        }

        .sidebar a {
            display: block;
            color: #ccc;
            padding: 15px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #007bff;
            color: white;
        }

        /* MAIN */
        .main {
            margin-left: 230px;
            padding: 30px;
        }

        /* CARD */
        .card-box {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .table th {
            background: #111;
            color: white;
        }

        /* BADGES */
        .badge-agent {
            background: #28a745;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .badge-user {
            background: #6c757d;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }

        .badge-admin {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
        }

        /* SEARCH BAR */
        .search-box {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
        }

        .table-responsive {
    overflow-x: auto;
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
        <h4 class="text-center text-white py-3">Admin</h4>
        <a href="index.php">Dashboard</a>
        <a href="properties.php">Properties</a>
        <a href="users.php" style="background:#007bff;color:white;">Users</a>
        <a href="payments.php">Payments</a>
        <a href="../index.php">View Site</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <h2 class="mb-4">Manage Users</h2>

        <div class="card-box">

            <!-- SEARCH + FILTER -->
            <form method="GET" class="search-box">
                <input type="text" name="search" class="form-control" placeholder="Search name or email..." value="<?php echo $search; ?>">

                <select name="type" class="form-control">
                    <option value="">All</option>
                    <option value="agent" <?php if ($filter == 'agent') echo 'selected'; ?>>Agent</option>
                    <option value="user" <?php if ($filter == 'user') echo 'selected'; ?>>User</option>
                </select>

                <button class="btn btn-primary">Filter</button>
            </form>

            <table class="table table-bordered table-hover">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Type</th>
                        <th>Action</th>
                        <th>Status</th>
                        <th>Edit role</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while ($row = mysqli_fetch_assoc($query)) { ?>

                        <?php
                        $isAdmin = ($row['uemail'] == $admin_email);
                        ?>

                        <tr>
                            <td><?php echo $row['uid']; ?></td>
                            <td><?php echo $row['uname']; ?></td>
                            <td><?php echo $row['uemail']; ?></td>

                            <td>
                                <?php if ($isAdmin) { ?>
                                    <span class="badge-admin">Admin</span>
                                <?php } elseif ($row['utype'] == 'agent') { ?>
                                    <span class="badge-agent">Agent</span>
                                <?php } else { ?>
                                    <span class="badge-user">User</span>
                                <?php } ?>
                            </td>

                            <td>
                                <?php if (!$isAdmin) { ?>

                                    <?php if ($row['status'] == 'active') { ?>

                                        <a href="?disable=<?php echo $row['uid']; ?>"
                                            class="btn btn-warning btn-sm"
                                            onclick="return confirm('Disable this user?')">
                                            Disable
                                        </a>

                                    <?php } else { ?>

                                        <a href="?enable=<?php echo $row['uid']; ?>"
                                            class="btn btn-success btn-sm"
                                            onclick="return confirm('Enable this user?')">
                                            Enable
                                        </a>

                                    <?php } ?>

                                <?php } else { ?>
                                    <span class="text-muted">Protected</span>
                                <?php } ?>


                            <td>
                                <?php if ($row['status'] == 'active') { ?>
                                    <span class="text-success font-weight-bold">Active</span>
                                <?php } else { ?>
                                    <span class="text-danger font-weight-bold">Disabled</span>
                                <?php } ?>
                            </td>

                           <td>
    <?php if (!$isAdmin): ?>
        <a href="edit_user.php?id=<?php echo $row['uid']; ?>" class="btn btn-info btn-sm">Edit</a>
    <?php endif; ?>
</td>
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

</body>

</html>