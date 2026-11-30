<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "suhail_nights";

$db_link = mysqli_connect($servername, $username, $password, $dbname);

if (!$db_link) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
