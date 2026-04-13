<?php
session_start();
include("../config.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit;
}

// STATS
$p = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) as total FROM property"));
$u = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) as total FROM user"));
$t = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) as total FROM transactions"));

// TOTAL REVENUE
$rev = mysqli_fetch_assoc(mysqli_query($con,"
SELECT SUM(amount) as total FROM transactions WHERE status='successful'
"));

// CHART DATA (LAST 7 DAYS)
$chart_query = mysqli_query($con, "
SELECT DATE(created_at) as day, SUM(amount) as total 
FROM transactions 
WHERE status='successful'
GROUP BY DATE(created_at)
ORDER BY day ASC
LIMIT 7
");

$labels = [];
$data = [];

while($row = mysqli_fetch_assoc($chart_query)){
    $labels[] = date("M d", strtotime($row['day']));
    $data[] = (float)$row['total'];
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Dashboard</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="../css/bootstrap.min.css">

<style>

body {
    margin:0;
    font-family: 'Segoe UI', sans-serif;
    background:#f4f6f9;
}

/* SIDEBAR */
.sidebar {
    position: fixed;
    width: 240px;
    height: 100%;
    background: #111;
    transition: 0.3s;
}

.sidebar a {
    display:block;
    color:#ccc;
    padding:15px;
    text-decoration:none;
}

.sidebar a:hover {
    background:#007bff;
    color:white;
}

/* MAIN */
.main {
    margin-left:240px;
    padding:20px;
    transition:0.3s;
}

/* CARDS */
.card-box {
    padding:25px;
    border-radius:12px;
    color:white;
    text-align:center;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.bg1{background:#007bff;}
.bg2{background:#28a745;}
.bg3{background:#ffc107; color:black;}
.bg4{background:#6f42c1;}

/* CHART */
.chart-box {
    background:white;
    padding:20px;
    border-radius:12px;
    margin-top:30px;
    box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

/* MOBILE */
.menu-btn {
    display:none;
    font-size:22px;
    background:#111;
    color:white;
    border:none;
    padding:10px 15px;
}

@media(max-width:768px){

    .sidebar {
        left:-240px;
    }

    .sidebar.active {
        left:0;
    }

    .main {
        margin-left:0;
    }

    .menu-btn {
        display:block;
        margin-bottom:15px;
    }
}

</style>

</head>

<body>

<!-- MENU BUTTON -->
<button class="menu-btn" onclick="toggleMenu()">☰ Menu</button>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4 class="text-center text-white py-3">Admin</h4>
    <a href="index.php">Dashboard</a>
    <a href="properties.php">Properties</a>
    <a href="users.php">Users</a>
    <a href="payments.php">Payments</a>
    <a href="../index.php">View Site</a>
    <a href="logout.php">Logout</a>
</div>

<!-- MAIN -->
<div class="main">

    <h3 class="mb-4">Dashboard Overview</h3>

    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card-box bg1">
                <h2><?php echo $p['total']; ?></h2>
                <p>Properties</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card-box bg2">
                <h2><?php echo $u['total']; ?></h2>
                <p>Users</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card-box bg3">
                <h2><?php echo $t['total']; ?></h2>
                <p>Payments</p>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card-box bg4">
                <h2>$<?php echo number_format($rev['total'] ?? 0); ?></h2>
                <p>Total Revenue</p>
            </div>
        </div>

    </div>

    <!-- CHART -->
    <div class="chart-box">
        <h5 class="mb-3">Revenue (Last 7 Days)</h5>
        <canvas id="myChart"></canvas>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

function toggleMenu(){
    document.querySelector(".sidebar").classList.toggle("active");
}

// CHART
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Revenue ($)',
            data: <?php echo json_encode($data); ?>,
            borderWidth: 3,
            tension: 0.4
        }]
    },
    options: {
        responsive: true
    }
});

</script>

</body>
</html>