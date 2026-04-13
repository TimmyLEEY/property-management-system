<?php
session_start();
include("../config.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

// FETCH PAYMENTS WITH JOIN
$query = mysqli_query($con,"
    SELECT 
        transactions.*, 
        property.title AS property_title,
        agent.uname AS agent_name,
        buyer.uname AS buyer_name
    FROM transactions
    LEFT JOIN property ON transactions.property_id = property.pid
    LEFT JOIN user AS agent ON transactions.agent_id = agent.uid
    LEFT JOIN user AS buyer ON transactions.user_id = buyer.uid
    ORDER BY transactions.id DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>All Payments</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<link rel="stylesheet" href="../css/bootstrap.min.css">

<style>
/* SIDEBAR */
.sidebar{
    position:fixed;
    width:230px;
    height:100%;
    background:#111;
    padding-top:20px;
}
.sidebar h4{
    color:#fff;
}
.sidebar a{
    display:block;
    color:#ccc;
    padding:15px;
    text-decoration:none;
    font-weight:500;
}
.sidebar a:hover, .sidebar a.active{
    background:#007bff;
    color:white;
}

/* MAIN CONTENT */
.main{
    margin-left:230px;
    padding:30px;
}

/* CARD */
.card-box{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    overflow-x:auto;
}

.table th{
    background:#111;
    color:white;
}

.status-success{ color:green; font-weight:bold; }
.status-pending{ color:orange; font-weight:bold; }
.status-failed{ color:red; font-weight:bold; }

.btn-receipt{
    background:#28a745;
    color:#fff;
    border:none;
    padding:5px 10px;
    border-radius:5px;
    font-size:14px;
    text-decoration:none;
}
.btn-receipt:hover{
    background:#218838;
    color:#fff;
    text-decoration:none;
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center py-3">Admin</h4>
    <a href="index.php">Dashboard</a>
    <a href="properties.php">Properties</a>
    <a href="users.php">Users</a>
    <a href="payments.php" class="active">Payments</a>
    <a href="../index.php">View Site</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <h2 class="mb-4">All Payments</h2>

    <div class="card-box">

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Property</th>
                    <th>Paid By</th>
                    <th>Agent</th>
                    <th>Amount</th>
                    <th>TX Ref</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Receipt</th>
                </tr>
            </thead>
            <tbody>

            <?php while($row = mysqli_fetch_assoc($query)){ ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['property_title'] ?? 'N/A'; ?></td>
                    <td><?php echo $row['buyer_name'] ?? 'Unknown'; ?></td>
                    <td><?php echo $row['agent_name'] ?? 'Unknown'; ?></td>
                    <td>$<?php echo number_format($row['amount'],2); ?></td>
                    <td><?php echo $row['tx_ref'] ?? 'N/A'; ?></td>
                    <td class="status-<?php echo strtolower($row['status']); ?>">
                        <?php echo ucfirst($row['status']); ?>
                    </td>
                    <td><?php echo date("F j, Y g:i A", strtotime($row['created_at'])); ?></td>
                    <td>
                        <a href="view_receipt.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn-receipt">View</a>
                    </td>
                </tr>
            <?php } ?>

            </tbody>
        </table>

    </div>

</div>

</body>
</html>