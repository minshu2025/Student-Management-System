<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$db   = "schoolproject";
$port = 3307;

$conn = mysqli_connect($host, $user, $pass, $db, $port);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>