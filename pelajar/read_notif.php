<?php
include '../config/db.php';
session_start();

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $conn->query("
        UPDATE notifikasi 
        SET StatusBaca='Dibaca' 
        WHERE IDNotifikasi='$id'
    ");
}

header("Location: dashboard.php");
exit();
?>
