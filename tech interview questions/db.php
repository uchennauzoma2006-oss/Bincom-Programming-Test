<?php
// Database connection using mysqli
$host = 'localhost'; // Change if needed
$dbname = 'bincom_test'; // Change to your database name
$user = 'root'; // Change to your username
$pass = ''; // Change to your password

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
