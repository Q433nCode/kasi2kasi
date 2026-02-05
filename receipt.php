<?php
include 'db.php';
$route = $_POST['route'];
$amount = $_POST['amount'];
$ref = "KASI".rand(10000,99999);
$conn->query("INSERT INTO payments(route,amount,ref) VALUES('$route',$amount,'$ref')");
?>
<!DOCTYPE html>
<html>
<head>
<meta name='viewport' content='width=device-width,initial-scale=1'>
<title>Receipt</title>
<style>
body{font-family:Arial;padding:20px;background:#f4f4f4;}
.box{background:#fff;padding:15px;border-radius:10px;max-width:400px;margin:auto;text-align:center;}
.logo-bounce{width:140px;display:block;margin:20px auto;animation:bounce 2s ease-in-out infinite;}
@keyframes bounce{0%,100%{transform:translateY(0);}50%{transform:translateY(-12px);}}
</style>
</head>
<body>

<img src='https://i.imgur.com/KcZfC5D.png' class='logo-bounce'>

<div class='box'>
<h2>Payment Successful ✔</h2>
<p>Route: <?php echo $route; ?></p>
<p>Amount: R<?php echo $amount; ?></p>
<p>Ref: <?php echo $ref; ?></p>
<p>Show this to the driver</p>
</div>

</body>
</html>
