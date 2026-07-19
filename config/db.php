<?php

$servername = "lrgs.ftsm.ukm.my";
$username = "a203694";
$password = "largewhitesheep";
$dbname = "a203694";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
