<?php
session_start();
include("config.php");

// 🔒 Protect page
if(!isset($_SESSION['uid'])){
    header("Location: login.php");
    exit;
}

// GET DATA
$pid   = $_GET['pid'] ?? null;
$agent = $_GET['agent'] ?? null;
$price = $_GET['price'] ?? 0;

$uid = $_SESSION['uid'];

// ✅ CONVERT USD → NGN
$rate = 1500; // You can adjust this later
$price_ngn = $price * $rate;

// FETCH USER
$user = mysqli_fetch_assoc(mysqli_query($con,"SELECT uname, uemail FROM user WHERE uid='$uid'"));
$email = $user['uemail'];
$name  = $user['uname'];

// FETCH PROPERTY
$property = mysqli_fetch_assoc(mysqli_query($con,"SELECT title, location FROM property WHERE pid='$pid'"));

include("include/header.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<title>Secure Payment</title>

<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" type="text/css" href="css/bootstrap-slider.css">
<link rel="stylesheet" type="text/css" href="css/jquery-ui.css">
<link rel="stylesheet" type="text/css" href="css/layerslider.css">
<link rel="stylesheet" type="text/css" href="css/color.css" id="color-change">
<link rel="stylesheet" type="text/css" href="css/owl.carousel.min.css">
<link rel="stylesheet" type="text/css" href="css/font-awesome.min.css">
<link rel="stylesheet" type="text/css" href="fonts/flaticon/flaticon.css">
<link rel="stylesheet" type="text/css" href="css/style.css">
<script src="https://checkout.flutterwave.com/v3.js"></script>

<style>

body{
background:#f4f6f9;
}

.payment-container{
max-width:1100px;
margin:60px auto;
display:flex;
gap:30px;
}

.payment-left{
flex:2;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 15px rgba(0,0,0,0.05);
}

.payment-right{
flex:1;
background:#111;
color:white;
padding:30px;
border-radius:10px;
height:fit-content;
position:sticky;
top:100px;
}

.section-title{
font-size:20px;
font-weight:bold;
margin-bottom:15px;
}

.info-box{
background:#f9f9f9;
padding:15px;
border-radius:6px;
margin-bottom:15px;
}

.summary-item{
display:flex;
justify-content:space-between;
margin-bottom:10px;
}

.total{
font-size:22px;
font-weight:bold;
color:#28a745;
}

.pay-btn{
width:100%;
padding:15px;
font-size:18px;
border:none;
border-radius:8px;
background:#007bff;
color:white;
transition:0.3s;
}

.pay-btn:hover{
background:#0056b3;
}

.loader{
display:none;
text-align:center;
margin-top:15px;
}

</style>

</head>

<body>

<div class="payment-container">

    <!-- LEFT -->
    <div class="payment-left">

        <h3 class="section-title">Customer Details</h3>

        <div class="info-box">
            <strong>Name:</strong> <?php echo $name; ?><br>
            <strong>Email:</strong> <?php echo $email; ?>
        </div>

        <h3 class="section-title">Property Details</h3>

        <div class="info-box">
            <strong>Property:</strong> <?php echo $property['title']; ?><br>
            <strong>Location:</strong> <?php echo $property['location']; ?>
        </div>

        <h3 class="section-title">Payment Method</h3>

        <div class="info-box">
            Pay securely using card or bank transfer via Flutterwave.
        </div>

    </div>


    <!-- RIGHT -->
    <div class="payment-right">

        <h4>Payment Summary</h4>
        <hr style="background:#444;">

        <div class="summary-item">
            <span>Property</span>
            <span><?php echo $property['title']; ?></span>
        </div>

        <div class="summary-item">
            <span>Amount</span>
            <span>
                $<?php echo number_format($price,2); ?><br>
                <small>₦<?php echo number_format($price_ngn,2); ?></small>
            </span>
        </div>

        <hr style="background:#444;">

        <div class="summary-item total">
            <span>Total</span>
            <span>
                $<?php echo number_format($price,2); ?><br>
                <small>₦<?php echo number_format($price_ngn,2); ?></small>
            </span>
        </div>

        <br>

        <button id="payBtn" class="pay-btn" onclick="makePayment()">
            Pay Securely (₦<?php echo number_format($price_ngn); ?>)
        </button>

        <div class="loader" id="loader">
            Processing payment...
        </div>

    </div>

</div>


<script>

function makePayment() {

    document.getElementById("payBtn").disabled = true;
    document.getElementById("loader").style.display = "block";

    let txRef = "TX" + Date.now();

    FlutterwaveCheckout({

        public_key: "PUT-YOUR-KEY-HERE",

        tx_ref: txRef,

        // ✅ USE NGN
        amount: <?php echo json_encode($price_ngn); ?>,
        currency: "NGN",

        payment_options: "card,banktransfer",

        customer: {
            email: <?php echo json_encode($email); ?>,
            name: <?php echo json_encode($name); ?>
        },

        callback: function (response) {

            window.location.href =
            "verify_payment.php?pid=<?php echo $pid; ?>" +
            "&agent=<?php echo $agent; ?>" +
            "&tx_ref=" + txRef +
            "&payment_ref=" + response.transaction_id;

        },

        onclose: function() {
            document.getElementById("payBtn").disabled = false;
            document.getElementById("loader").style.display = "none";
        },

        customizations: {
            title: "Secure Property Payment",
            description: "Fast & secure checkout",
            logo: "https://flutterwave.com/images/logo.png"
        }

    });

}

</script>

<?php include("include/footer.php"); ?>

 <script src="js/jquery.min.js"></script>
    <script src="js/greensock.js"></script>
    <script src="js/layerslider.transitions.js"></script>
    <script src="js/layerslider.kreaturamedia.jquery.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/tmpl.js"></script>
    <script src="js/jquery.dependClass-0.1.js"></script>
    <script src="js/draggable-0.1.js"></script>
    <script src="js/jquery.slider.js"></script>
    <script src="js/wow.js"></script>
    <script src="js/custom.js"></script>

</body>
</html>