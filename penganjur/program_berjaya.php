<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Penganjur") {
    header("Location: ../login.php");
    exit();
}

$idPenganjur = $_SESSION['IDPengguna'];

$result = $conn->query("
SELECT *
FROM program
WHERE IDPenganjur='$idPenganjur'
AND StatusProgram='Aktif'
");
?>