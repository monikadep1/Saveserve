<?php
$host = getenv('MYSQLHOST') ?: 'localhost';
$username = getenv('MYSQLUSER') ?:'root';
$password = getenv('MYSQLPASSWORD') ?: '';
$database = getenv('MYSQLDATABASE') ?:'saveserve';
$port = getenv('MYSQLPORT') ?: 3306;

$conn = mysqli_connect($host, $username, $password, $database, (int)$port);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
