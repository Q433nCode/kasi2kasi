<?php
$fullname = $_POST['fullname'];
$phone    = $_POST['phone'];
$route    = $_POST['route'];

$ref = "K2K-" . rand(10000,99999);  // unique reference

$qr_data = urlencode("REF:$ref;NAME:$fullname;ROUTE:$route;PHONE:$phone;PAID:yes");

// TODO: Insert into MySQL
// $sql = "INSERT INTO payments (fullname, phone, route, ref_no, status)
// VALUES ('$fullname','$phone','$route','$ref','Paid')";
?>

<?php include "header1.php"; ?>

<div class="qr-container">

    <h2>Payment Successful 🎉</h2>
    <p>Show this QR code to the driver</p>

    <div class="qr-box">
        <img src="https://chart.googleapis.com/chart?cht=qr&chs=300x300&chl=<?= $qr_data; ?>" />
    </div>

    <p><strong>Reference Number:</strong> <?= $ref; ?></p>
    <p><strong>Route:</strong> <?= $route; ?></p>

    <a href="customer_dashboard.php" class="dash-btn">Go to Dashboard</a>

</div>

<style>
.qr-container{
    width:92%; margin:20px auto; background:#fff; padding:20px;
    border-radius:14px; box-shadow:0 0 10px #0002; text-align:center;
}
.qr-box img{ width:60%; border-radius:10px; }
.dash-btn{
    display:block; background:#000; color:#fff; padding:12px;
    margin-top:20px; border-radius:10px; text-decoration:none;
}
</style>

<?php include "footer.php"; ?>
