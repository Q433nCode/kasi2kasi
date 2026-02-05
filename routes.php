<?php
include 'db.php';
$routes = [];
$result = $conn->query("SELECT * FROM routes");
while($r = $result->fetch_assoc()){
    $routes[] = $r;
}
?>
<?php include 'header.php'; ?>


<?php
session_start();

include 'db.php';
if($_POST){
    $s = $_POST['start'];
    $e = $_POST['end'];
    $f = $_POST['fare'];
    $conn->query("INSERT INTO routes(start,end,fare) VALUES('$s','$e',$f)");
}
$result = $conn->query("SELECT * FROM routes");
?>
<!DOCTYPE html>
<html>
<head><meta name='viewport' content='width=device-width,initial-scale=1'><title>Route Manager</title></head>
<body>

<h2>Route Manager</h2>

<form method='POST'>
<input name='start' placeholder='Pick up' required>
<input name='end' placeholder='Destination' required>
<input name='fare' placeholder='Fare' required>

<button>Add Route</button>
</form>

<hr>
<h3>Existing Routes:</h3>
<?php while($r=$result->fetch_assoc()){
    echo $r['start']." → ".$r['end']." = R".$r['fare']."<br>";
} ?>

<style>
body{font-family:Arial;padding:20px;background:#f4f4f4;}
.box{background:#fff;padding:15px;border-radius:10px;max-width:400px;margin:auto;}
input{padding:10px;width:20%;background:#fff;color:black;border:50;border-radius:8px;}
button{padding:10px;width:10%;background:black;color:#fff;border:0;border-radius:8px;}
select{width:100%;padding:10px;margin:8px 0;}
.taxi-animation{width:100%;overflow:hidden;margin-bottom:20px;}
.taxi{width:120px;animation:drive 5s linear infinite;}
@keyframes drive{0%{transform:translateX(-150px);}100%{transform:translateX(100%);}}
.logo-bounce{width:140px;display:block;margin:20px auto;animation:bounce 2s ease-in-out infinite;}
@keyframes bounce{0%,100%{transform:translateY(0);}50%{transform:translateY(-12px);}}

/* Basic Layout */
body { margin:0; font-family: Arial, sans-serif; background:#f4f4f4; }
.site-header, .site-footer { background:#222; color:#fff; padding:10px 20px; text-align:center; }
.site-header .nav a { color:#fff; margin: 0 10px; text-decoration:none; font-weight:bold; }
.site-header .nav a:hover { text-decoration:underline; }

/* Logo Bounce Animation */
.logo-bounce { width:120px; display:inline-block; animation:bounce 2s ease-in-out infinite; }
@keyframes bounce { 0%,100% { transform:translateY(0); } 50% { transform:translateY(-15px); } }

/* Taxi Animation */
.taxi-animation { width:100%; overflow:hidden; position:relative; height:80px; margin:15px 0; }
.taxi-animation .taxi { width:80px; position:absolute; top:10px; animation:drive 6s linear infinite; }
.taxi-animation .taxi:nth-child(2) { top:40px; width:100px; animation-delay:3s; }
@keyframes drive {
    0% { transform:translateX(-150px); }
    100% { transform:translateX(100%); }
}

/* Footer Text */
.site-footer p { margin:10px 0 0; font-size:14px; }
</style>
</body>
</html>
<?php include 'footer.php'; ?>