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
<input name='start' placeholder='Start' required>
<input name='end' placeholder='End' required>
<input name='fare' placeholder='Fare' required>
<button>Add Route</button>
</form>

<hr>
<h3>Existing Routes:</h3>
<?php while($r=$result->fetch_assoc()){
    echo $r['start']." → ".$r['end']." = R".$r['fare']."<br>";
} ?>

</body>
</html>
