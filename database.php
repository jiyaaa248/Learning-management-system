<?php
// Establish database connection
$host = 'localhost';
$username = 'root';
$password = '';
$dbname = 'lms';
$connection = mysqli_connect($host, $username, $password, $dbname);

if (!$connection) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
