<?php
$servername = "localhost";
$username = "root";
$password = ""; // leave blank if no password
$dbname = "sipsavour_db";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
