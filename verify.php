<?php
include 'db.php';
include 'header.php';

$paid = null;

if($_POST){
    $ref = $_POST['ref'];
    $result = $conn->query("SELECT * FROM payments WHERE ref='$ref' LIMIT 1");
    $paid = $result->fetch_assoc();
}
?>

<div class="verify-box">
    <h2>Verify Passenger Payment</h2>

    <form method="POST">
        <input type="text" name="ref" placeholder="Enter Ref Number" required>
        <button type="submit">Verify</button>
    </form>

    <?php if($_POST){ ?>
        <div class="result-box">
            <?php if($paid){ ?>
                <h3 style="color:green;">PAID ✔</h3>
                <p>Route: <?= $paid['route'] ?></p>
                <p>Fare: R<?= $paid['amount'] ?></p>
                <p>Reference: <?= $paid['ref'] ?></p>
            <?php }else{ ?>
                <h3 style="color:red;">INVALID ❌</h3>
                <p>No matching payment found.</p>
            <?php } ?>
        </div>
    <?php } ?>
</div>

<?php include 'footer.php'; ?>

<style>
.verify-box{
    max-width:400px; margin:20px auto; background:white;
    padding:20px; border-radius:12px; text-align:center;
}
.verify-box input{
    width:100%; padding:12px; margin:10px 0; border-radius:8px;
    border:1px solid #ccc;
}
.verify-box button{
    background:black; color:white; padding:12px; width:100%;
    border:0; border-radius:8px; font-weight:bold;
}
.result-box{
    margin-top:20px; padding:15px; background:#f4f4f4; border-radius:10px;
}
</style>
<?php
$data = $_GET['data'];  // QR code content

// Extract the reference number
preg_match("/REF:(.*?);/", $data, $match);
$ref = $match[1];

// Replace with real MySQL
// $query = "SELECT * FROM payments WHERE ref_no='$ref' AND status='Paid'";
// $run = mysqli_query($conn,$query);

$found = true; // demo only

if($found){
    echo "Payment Verified: $ref ✔";
} else {
    echo "❌ Payment Not Found";
}
?>
