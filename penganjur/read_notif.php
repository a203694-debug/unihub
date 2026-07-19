<?php
include '../config/db.php';
session_start();

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

$conn->query("
    UPDATE notifikasi 
    SET StatusBaca='Dibaca' 
    WHERE IDNotifikasi='$id'
");

header("Location: dashboard.php");
exit();
?>