<?php
session_start();
include 'db.php';
include 'header.php';

$role = $_SESSION['role'];

// fetch ride history
$payments = $conn->query("SELECT * FROM payments ORDER BY id DESC LIMIT 20");
?>

<div class="dash-box">
    <h2><?= ucfirst($role) ?> Dashboard</h2>

    <?php if($role == 'driver'){ ?>
        <h3>Quick Actions</h3>
        <a class="btn" href="verify.php">🔎 Verify Payment</a>
    <?php } ?>

    <?php if($role == 'admin'){ ?>
        <h3>Admin Actions</h3>
        <a class="btn" href="routes_admin.php">🛣 Manage Routes</a>
    <?php } ?>

    <?php if($role == 'customer'){ ?>
        <h3> Actions</h3>
        <a class="btn" href="customer_dashboard.php">🛣 Dashboard</a>
    <?php } ?>
    <hr>

    <h3>Recent Ride Payments</h3>
    <div class="history">
        <?php while($p = $payments->fetch_assoc()){ ?>
            <div class="ride">
                <p><strong><?= $p['route'] ?></strong></p>
                <p>Ref: <?= $p['ref'] ?></p>
                <p>Amount: R<?= $p['amount'] ?></p>
            </div>
        <?php } ?>
    </div>

    <hr>

  
    

<style>
#driverPickupMap{
    width:100%;
    height:300px;
    border-radius:12px;
    margin-bottom:20px;
}
</style>

</div>

<?php include 'footer.php'; ?>

<style>
.dash-box{
    max-width:700px; margin:20px auto; background:white;
    padding:20px; border-radius:12px;
}
.btn{
    display:block; padding:12px; background:black; color:white;
    margin:10px 0; border-radius:8px; text-align:center;
    text-decoration:none; font-weight:bold;
}
.history .ride{
    background:#f8f8f8; padding:12px; border-radius:8px; margin:10px 0;
}
.route-preview{
    background:#f4f4f4; padding:15px; border-radius:12px; text-align:center;
}
.route-preview .taxi{
    width:80px; animation:drive 6s linear infinite;
}
</style>
