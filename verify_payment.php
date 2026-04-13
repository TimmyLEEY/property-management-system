<?php
session_start();
include("config.php");
include("include/header.php");

// GET VALUES
$pid = $_GET['pid'] ?? null;
$agent_id = $_GET['agent'] ?? null;
$tx_ref = $_GET['tx_ref'] ?? '';
$payment_ref = $_GET['payment_ref'] ?? '';
$user_id = $_SESSION['uid'] ?? null;

// VALIDATE
if (!$pid || !$agent_id || !$tx_ref || !$payment_ref || !$user_id) {
    die("Invalid payment data");
}

$check_property = mysqli_fetch_assoc(mysqli_query($con, 
"SELECT payment_status FROM property WHERE pid='$pid'"));

if($check_property && $check_property['payment_status'] == 'paid'){
    die("<div style='padding:50px;text-align:center;color:red;font-size:20px;'>
            This property has already been paid for.
         </div>");
}

// 🔒 FLUTTERWAVE SECRET KEY (PUT YOUR LIVE KEY HERE)
$secret_key = "FLWSECK_TEST-b76c9ff6d29b7757d133a5bd6bc392e1-X";

// VERIFY PAYMENT FROM FLUTTERWAVE
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => "https://api.flutterwave.com/v3/transactions/".$payment_ref."/verify",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => array(
        "Authorization: Bearer $secret_key"
    ),
));

$response = curl_exec($curl);
$result = json_decode($response, true);

// CHECK RESPONSE
if(!$result || $result['status'] != 'success'){
    die("Payment verification failed");
}

// ✅ GET REAL DATA FROM FLUTTERWAVE
$data = $result['data'];

if($data['status'] != 'successful'){
    die("Payment not successful");
}

// ✅ USE REAL AMOUNT FROM FLUTTERWAVE (NOT URL)
$amount = $data['amount'];


// 🚫 PREVENT DUPLICATE PAYMENT
$check_tx = mysqli_query($con, "SELECT * FROM transactions WHERE payment_ref='$payment_ref'");

if(mysqli_num_rows($check_tx) > 0){
    $message = "Payment already processed.";
} else {

    // ✅ INSERT TRANSACTION
    mysqli_query($con,"INSERT INTO transactions 
    (property_id, agent_id, user_id, amount, tx_ref, status, payment_ref)
    VALUES 
    ('$pid','$agent_id','$user_id','$amount','$tx_ref','successful','$payment_ref')");

    // ✅ WALLET UPDATE
    $wallet_check = mysqli_query($con, "SELECT * FROM wallets WHERE agent_id='$agent_id'");

    if(mysqli_num_rows($wallet_check) > 0){
        mysqli_query($con, "UPDATE wallets 
        SET balance = balance + $amount, updated_at = NOW() 
        WHERE agent_id = '$agent_id'");
    } else {
        mysqli_query($con, "INSERT INTO wallets (agent_id, balance, updated_at) 
        VALUES ('$agent_id', '$amount', NOW())");
    }

    $message = "Payment successful!";

    mysqli_query($con, "UPDATE property 
SET payment_status='paid' 
WHERE pid='$pid'");
    
}




// ✅ FETCH DETAILS FOR RECEIPT
$property = mysqli_fetch_assoc(mysqli_query($con,"SELECT title, location FROM property WHERE pid='$pid'"));

$agent = mysqli_fetch_assoc(mysqli_query($con,"SELECT uname FROM user WHERE uid='$agent_id'"));

$user = mysqli_fetch_assoc(mysqli_query($con,"SELECT uname FROM user WHERE uid='$user_id'"));

$receipt_id = "RCPT".rand(100000,999999);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Payment Receipt</title>

<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-slider.css">
<link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="css/layerslider.css">
<link rel="stylesheet" type="text/css" href="css/color.css">
<link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
<link rel="stylesheet" type="text/css" href="css/style.css">

<style>

body{
background:#f7f7f7;
}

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

.no-print{
margin-top:30px;
}

@media print{

header,
.no-print{
display:none;
}

.receipt-box{
box-shadow:none;
margin-top:20px;
}

}

</style>

</head>

<body>

<div class="receipt-box">

<div class="text-center">

<i class="fa fa-check-circle text-success" style="font-size:60px;"></i>

<h2 class="receipt-title"><?php echo $message; ?></h2>

</div>

<hr>

<table class="table table-bordered">

<tr>
<td><strong>Receipt ID</strong></td>
<td><?php echo $receipt_id; ?></td>
</tr>

<tr>
<td><strong>Property</strong></td>
<td><?php echo $property['title']; ?></td>
</tr>

<tr>
<td><strong>Location</strong></td>
<td><?php echo $property['location']; ?></td>
</tr>

<tr>
<td><strong>Agent</strong></td>
<td><?php echo $agent['uname']; ?></td>
</tr>

<tr>
<td><strong>Amount Paid</strong></td>
<td>$<?php echo number_format($amount,2); ?></td>
</tr>

<tr>
<td><strong>Date</strong></td>
<td><?php echo date("F j, Y g:i A"); ?></td>
</tr>

<tr>
<td><strong>Status</strong></td>
<td class="text-success">Successful</td>
</tr>

</table>


<div class="text-center no-print">

<button onclick="window.print()" class="btn btn-success">
Print Receipt
</button>

<a href="propertygrid.php" class="btn btn-primary">
Browse Properties
</a>

<a href="index.php" class="btn btn-secondary">
Home
</a>

</div>

</div>

<script src="js/bootstrap.min.js"></script>

</body>
</html>

<script src="js/jquery.min.js"></script> 
<!--jQuery Layer Slider --> 
<script src="js/greensock.js"></script> 
<script src="js/layerslider.transitions.js"></script> 
<script src="js/layerslider.kreaturamedia.jquery.js"></script> 
<!--jQuery Layer Slider --> 
<script src="js/popper.min.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<script src="js/owl.carousel.min.js"></script> 
<script src="js/tmpl.js"></script> 
<script src="js/jquery.dependClass-0.1.js"></script> 
<script src="js/draggable-0.1.js"></script> 
<script src="js/jquery.slider.js"></script> 
<script src="js/wow.js"></script> 
<script src="js/YouTubePopUp.jquery.js"></script> 
<script src="js/validate.js"></script> 
<script src="js/jquery.cookie.js"></script> 
<script src="js/custom.js"></script>

