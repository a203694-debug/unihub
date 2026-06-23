<?php
$conn = new mysqli("localhost", "root", "", "unihub");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
