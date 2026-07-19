<?php
session_start();
include '../config/db.php';

$idPenganjur = $_SESSION['IDPengguna'];

$result = $conn->query("
SELECT *
FROM program
WHERE IDPenganjur='$idPenganjur'
AND StatusProgram='Aktif'
");
?>