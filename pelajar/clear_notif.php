<?php
include '../config/db.php';
session_start();

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$idPelajar = $_SESSION['IDPengguna'];

// Update StatusPapar to 'Sorok' and set them as read
$conn->query("
    UPDATE notifikasi 
    SET StatusPapar='Sorok', StatusBaca='Dibaca' 
    WHERE IDPengguna='$idPelajar'
");

header("Location: dashboard.php");
exit();
?>
