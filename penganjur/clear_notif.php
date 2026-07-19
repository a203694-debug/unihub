<?php
include '../config/db.php';
session_start();

if(isset($_SESSION['IDPengguna'])) {
    $idPenganjur = $_SESSION['IDPengguna'];
    
    // Tukar status paparan jadi Sorok, tapi data TIDAK didelete
    $conn->query("
        UPDATE notifikasi 
        SET StatusPapar='Sorok' 
        WHERE IDPengguna='$idPenganjur'
    ");
}

header("Location: dashboard.php");
exit();
?>