
// Coordinates from DB
let pickup = [<?= $pickup_lat ?>, <?= $pickup_lng ?>];
let destination = [<?= $dest_lat ?>, <?= $dest_lng ?>];

// Setup map
let taxiMap = L.map('taxiMap').setView(pickup, 14);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(taxiMap);

// Route line
let route = [pickup, destination];
let polyline = L.polyline(route, {color: "blue", weight: 4}).addTo(taxiMap);
taxiMap.fitBounds(polyline.getBounds());

// Taxi icon
let taxiIcon = L.icon({
    iconUrl: "assets/taxi_icon.png", // your taxi image
    iconSize: [50, 50],
    iconAnchor: [25, 25]
});

// Moving marker
let taxiMarker = L.marker(pickup, {icon: taxiIcon}).addTo(taxiMap);

// Animation setup
let step = 0;
let speed = 0.0005; // Smaller = slower taxi

function animateTaxi() {
    if (step > 1) return; // stop animation

    let lat = pickup[0] + (destination[0] - pickup[0]) * step;
    let lng = pickup[1] + (destination[1] - pickup[1]) * step;

    taxiMarker.setLatLng([lat, lng]);
    step += speed;

    requestAnimationFrame(animateTaxi);
}

animateTaxi();

