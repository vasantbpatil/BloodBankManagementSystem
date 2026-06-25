<?php

session_start();

if(!isset($_SESSION['admin'])){
    die("Login required");
}

include 'db.php';

$totalDonors = $conn->query("SELECT COUNT(*) AS total FROM donors")->fetch_assoc()['total'];
$totalInventory = $conn->query("SELECT SUM(units) AS total FROM inventory")->fetch_assoc()['total'];

if($totalInventory == null){
    $totalInventory = 0;
}
$totalRequests = $conn->query("SELECT COUNT(*) AS total FROM requests")->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html>
<head>
<title>Blood Bank Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.dashboard-title{
    font-weight:700;
    color:#dc3545;
}

.stat-card{
    border:none;
    border-radius:20px;
    color:white;
    transition:0.3s;
}

.stat-card:hover{
    transform:translateY(-5px);
}

.donors{
    background:linear-gradient(135deg,#ff416c,#ff4b2b);
}

.inventory{
    background:linear-gradient(135deg,#36d1dc,#5b86e5);
}

.requests{
    background:linear-gradient(135deg,#11998e,#38ef7d);
}

.quick-btn{
    padding:12px 25px;
    font-size:18px;
    border-radius:12px;
}

</style>

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<h1 class="dashboard-title mb-4">
🩸 Blood Bank Dashboard
</h1>

<p class="text-muted">
Manage donors, inventory and blood requests from one place.
</p>

<div class="row g-4">

<div class="col-md-4">
    <div class="card stat-card donors shadow">
        <div class="card-body text-center">
            <h5>Total Donors</h5>
            <h1><?php echo $totalDonors; ?></h1>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="card stat-card inventory shadow">
        <div class="card-body text-center">
<h5>Total Blood Units</h5>            
<h1><?php echo $totalInventory; ?></h1>
        </div>
    </div>
</div>

<div class="col-md-4">
    <div class="card stat-card requests shadow">
        <div class="card-body text-center">
            <h5>Total Requests</h5>
            <h1><?php echo $totalRequests; ?></h1>
        </div>
    </div>
</div>

</div>

<div class="mt-5">

<a href="donors.php" class="btn btn-primary quick-btn">
👤 Donors
</a>

<a href="inventory.php" class="btn btn-success quick-btn">
🩸 Inventory
</a>

<a href="requests.php" class="btn btn-warning quick-btn">
📋 Requests
</a>

</div>

</div>

</body>
</html>