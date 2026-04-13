<?php
include("../config.php");

$id = $_GET['id'] ?? null;

if(!$id){
    echo "<div style='padding:50px; text-align:center; font-size:20px; color:red;'>Invalid transaction ID.</div>";
    exit;
}

$query = mysqli_query($con,"
SELECT 
    transactions.*,
    property.title AS property_title,
    property.location AS property_location,
    buyer.uname AS buyer_name,
    agent.uname AS agent_name
FROM transactions
LEFT JOIN property ON transactions.property_id = property.pid
LEFT JOIN user AS buyer ON transactions.user_id = buyer.uid
LEFT JOIN user AS agent ON transactions.agent_id = agent.uid
WHERE transactions.id='$id'
");

$row = mysqli_fetch_assoc($query);

if(!$row){
    echo "<div style='padding:50px; text-align:center; font-size:20px; color:red;'>Transaction not found.</div>";
    exit;
}

$receipt_id = "RCPT".str_pad($row['id'],6,"0",STR_PAD_LEFT);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Transaction Receipt</title>
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<link rel="stylesheet" href="../css/bootstrap.min.css">
<link rel="stylesheet" href="../css/font-awesome.min.css">
<style>
body { background:#f7f7f7; }
.receipt-box{
    max-width:650px;
    margin:80px auto;
    background:white;
    padding:40px;
    border-radius:8px;
    box-shadow:0 0 15px rgba(0,0,0,0.1);
}
.receipt-title{
    color:#28a745;
    font-size:32px;
    font-weight:bold;
    margin-bottom:20px;
}
.no-print{ margin-top:30px; }
.table th{ background:#28a745; color:white; }
@media print{
    header, .no-print{ display:none; }
    .receipt-box{ box-shadow:none; margin-top:20px; }
}
</style>
</head>
<body>

<div class="receipt-box">
    <div class="text-center">
        <i class="fa fa-check-circle text-success" style="font-size:60px;"></i>
        <h2 class="receipt-title">Payment Successful</h2>
    </div>

    <hr>

    <table class="table table-bordered">
        <tr>
            <td><strong>Receipt ID</strong></td>
            <td><?php echo $receipt_id; ?></td>
        </tr>
        <tr>
            <td><strong>Transaction Ref</strong></td>
            <td><?php echo $row['tx_ref']; ?></td>
        </tr>
        <tr>
            <td><strong>Property</strong></td>
            <td><?php echo $row['property_title'] ?? 'N/A'; ?></td>
        </tr>
        <tr>
            <td><strong>Location</strong></td>
            <td><?php echo $row['property_location'] ?? 'N/A'; ?></td>
        </tr>
        <tr>
            <td><strong>Paid By</strong></td>
            <td><?php echo $row['buyer_name'] ?? 'Unknown'; ?></td>
        </tr>
        <tr>
            <td><strong>Agent</strong></td>
            <td><?php echo $row['agent_name'] ?? 'Unknown'; ?></td>
        </tr>
        <tr>
            <td><strong>Amount Paid</strong></td>
            <td>$<?php echo number_format($row['amount'],2); ?></td>
        </tr>
        <tr>
            <td><strong>Status</strong></td>
            <td class="text-success"><?php echo ucfirst($row['status']); ?></td>
        </tr>
        <tr>
            <td><strong>Date</strong></td>
            <td><?php echo date("F j, Y g:i A", strtotime($row['created_at'])); ?></td>
        </tr>
    </table>

    <div class="text-center no-print">
        <button onclick="window.print()" class="btn btn-success">Print Receipt</button>
        <a href="payments.php" class="btn btn-primary">Back to Payments</a>
    </div>
</div>

<script src="../js/bootstrap.min.js"></script>
</body>
</html>