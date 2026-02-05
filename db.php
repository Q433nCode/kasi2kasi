<?php
$host = 'localhost';
$dbname = 'kasi2kasi';
$user = 'root';
$pass = ''; // set your MySQL password

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
