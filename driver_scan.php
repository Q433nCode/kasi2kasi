<?php include "header.php"; ?>

<div class="scan-container">
    <h2>Scan Passenger QR Code</h2>

    <div id="reader" style="width:100%;"></div>

    <div id="result-box" class="hidden">
        <h3>Scan Result</h3>
        <p id="scan-result"></p>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>

<script>
function onScanSuccess(decodedText) {
    document.getElementById("scan-result").innerText = decodedText;
    document.getElementById("result-box").classList.remove("hidden");

    // SEND TO VERIFY.PHP
    fetch("verify_payment.php?data=" + encodeURIComponent(decodedText))
    .then(res => res.text())
    .then(show => alert(show));
}

let scanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: 250 });
scanner.render(onScanSuccess);
</script>

<style>
.scan-container{
    width:92%; margin:20px auto; background:#fff; padding:20px;
    border-radius:14px; box-shadow:0 0 10px #0002;
    text-align:center;
}
#result-box{ margin-top:20px; background:#fafafa; padding:12px; border-radius:10px; }
.hidden{ display:none; }
</style>

<?php include "footer.php"; ?>
