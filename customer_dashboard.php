<?php
// Example data — replace with MySQL results
$customer_name = "Xolile";
$current_route = "QwaQwa → Bethlehem";
$ref_no = "K2K-78291";
$payment_status = "Paid";
$rides = [
    ["route" => "Phuthaditjhaba → Harrismith", "date" => "2026-01-10", "amount" => "R25", "status" => "Paid"],
    ["route" => "QwaQwa → Bethlehem", "date" => "2026-01-08", "amount" => "R40", "status" => "Paid"],
];
?>

<?php include("header1.php"); ?>

<div class="dashboard-container">

    <h2>Welcome, <?php echo $customer_name; ?> 👋</h2>

    <!-- CURRENT TRIP CARD -->
    <div class="card current-trip">
        <h3>Current Trip</h3>
        <p><strong>Route:</strong> <?php echo $current_route; ?></p>
        <p><strong>Reference No:</strong> <?php echo $ref_no; ?></p>
        <p><strong>Payment Status:</strong> 
            <span class="status paid"><?php echo $payment_status; ?></span>
        </p>

        <button class="qr-btn">Show QR Code</button>
    </div>

    <!-- RIDE HISTORY -->
    <h3>Ride History</h3>
    <table class="rides-table">
        <tr>
            <th>Route</th>
            <th>Date</th>
            <th>Amount</th>
            <th>Status</th>
        </tr>

        <?php foreach($rides as $r): ?>
        <tr>
            <td><?php echo $r['route']; ?></td>
            <td><?php echo $r['date']; ?></td>
            <td><?php echo $r['amount']; ?></td>
            <td><span class="status paid"><?php echo $r['status']; ?></span></td>
        </tr>
        <?php endforeach; ?>

    </table>

    <h3>Your Trip Map</h3>
<div id="tripMap"></div>

<script>
let tripMap = L.map('tripMap').setView([<?= $pickup_lat ?>, <?= $pickup_lng ?>], 13);

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png')
.addTo(tripMap);

// Pickup
L.marker([<?= $pickup_lat ?>, <?= $pickup_lng ?>])
.addTo(tripMap)
.bindPopup("Pickup Location");

// Destination
L.marker([<?= $dest_lat ?>, <?= $dest_lng ?>])
.addTo(tripMap)
.bindPopup("Destination");

// Draw Route Line
var routeLine = L.polyline([
    [<?= $pickup_lat ?>, <?= $pickup_lng ?>],
    [<?= $dest_lat ?>, <?= $dest_lng ?>]
], {color: 'blue', weight:4}).addTo(tripMap);

tripMap.fitBounds(routeLine.getBounds());
</script>

<style>
#tripMap{
    width:100%; 
    height:300px; 
    border-radius:12px; 
    margin-bottom:20px;
}
</style>

</div>

<?php include("footer.php"); ?>


<style>
/* Dashboard Layout */
.dashboard-container {
    width: 92%;
    margin: 20px auto;
    background: #fff;
    padding: 20px;
    border-radius: 14px;
    box-shadow: 0 0 10px #0002;
}

h2, h3 { color: #222; }

/* Card */
.card {
    background:#fafafa;
    padding:15px;
    border-radius:12px;
    box-shadow:0 0 8px #0001;
    margin-bottom:20px;
}

/* Ride History Table */
.rides-table {
    width:100%;
    border-collapse:collapse;
    background:#fff;
    border-radius:10px;
    overflow:hidden;
}

.rides-table th {
    background:#222;
    padding:10px;
    color:#fff;
}

.rides-table td {
    padding:10px;
    border-bottom:1px solid #eee;
}

/* Paid/Unpaid styling */
.status {
    padding:4px 8px;
    border-radius:6px;
    color:#fff;
    font-size:12px;
}

.status.paid { background:#0cbb52; }
.status.unpaid { background:#d62828; }

/* QR button */
.qr-btn {
    width:100%;
    padding:12px;
    border:none;
    background:#000;
    color:#fff;
    border-radius:10px;
    font-size:16px;
    margin-top:10px;
}

/* Responsive */
@media(max-width:600px){
    .rides-table th, .rides-table td { font-size:12px; }
}
</style>
