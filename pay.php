<?php
// Replace with MySQL fetch
$routes = [
    ["id"=>1,"route"=>"QwaQwa → Bethlehem","price"=>"R40"],
    ["id"=>2,"route"=>"Phuthaditjhaba → Harrismith","price"=>"R25"],
    ["id"=>3,"route"=>"QwaQwa → Phuthaditjhaba","price"=>"R15"],
];
?>

<?php include "header.php"; ?>

<div class="pay-container">

    <h2>Make a Payment</h2>

    <form action="generate_qr.php" method="POST">

        <label>Full Name</label>
        <input type="text" name="fullname" required>

        <label>Phone Number</label>
        <input type="text" name="phone" required>

        <label>Select Route</label>
        <select name="route" required>
            <option disabled selected>Select your route</option>
            <?php foreach($routes as $r): ?>
                <option value="<?= $r['route']; ?>">
                    <?= $r['route']; ?> (<?= $r['price']; ?>)
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="pay-btn">Proceed to Generate QR</button>

    </form>
<label>Your Pickup Location</label>
<div id="pickupMap"></div>
<input type="hidden" name="pickup_lat" id="pickup_lat">
<input type="hidden" name="pickup_lng" id="pickup_lng">

<label>Your Destination</label>
<div id="destinationMap"></div>
<input type="hidden" name="dest_lat" id="dest_lat">
<input type="hidden" name="dest_lng" id="dest_lng">

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
// Pickup Map
let pickupMap = L.map('pickupMap').setView([-28.535, 28.825], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(pickupMap);

let pickupMarker;

pickupMap.on('click', function(e){
    document.getElementById('pickup_lat').value = e.latlng.lat;
    document.getElementById('pickup_lng').value = e.latlng.lng;

    if(pickupMarker) pickupMarker.remove();
    pickupMarker = L.marker(e.latlng).addTo(pickupMap);
});

// Destination Map
let destMap = L.map('destinationMap').setView([-28.535, 28.825], 13);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(destMap);

let destMarker;

destMap.on('click', function(e){
    document.getElementById('dest_lat').value = e.latlng.lat;
    document.getElementById('dest_lng').value = e.latlng.lng;

    if(destMarker) destMarker.remove();
    destMarker = L.marker(e.latlng).addTo(destMap);
});
</script>

<style>
#pickupMap, #destinationMap{
    width:100%; 
    height:250px; 
    margin-bottom:15px;
    border-radius:10px;
}
</style>
</div>

<style>
.pay-container{
    width:92%; margin:20px auto; background:#fff; padding:20px;
    border-radius:14px; box-shadow:0 0 10px #0002;
}
label{ font-weight:bold; display:block; margin-top:10px; }
input, select{
    width:100%; padding:12px; border:1px solid #ddd;
    border-radius:10px; margin-top:5px;
}
.pay-btn{
    width:100%; padding:14px; margin-top:15px; 
    background:#000; color:#fff; border:none; border-radius:10px;
    font-size:16px;
}
</style>

<?php include "footer.php"; ?>

