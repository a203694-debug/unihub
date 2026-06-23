<?php
include '../config/db.php';

$id = $_GET['id'];

$conn->query("
    UPDATE notifikasi 
    SET StatusBaca='Dibaca' 
    WHERE IDNotifikasi='$id'
");

header("Location: dashboard.php");
?>