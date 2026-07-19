<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$userId = $_SESSION['IDPengguna'];
$idProgram = $_GET['id'];

/* CHECK DUPLICATE */
$check = $conn->query("
    SELECT * FROM pendaftaran
    WHERE IDPengguna='$userId'
    AND IDProgram='$idProgram'
");

if($check->num_rows == 0){

    $idPendaftaran = "PD".time();

    $conn->query("
        INSERT INTO pendaftaran
        (IDPendaftaran, IDPengguna, IDProgram)
        VALUES
        ('$idPendaftaran', '$userId', '$idProgram')
    ");
}

/* GET PROGRAM LINK */
$program = $conn->query("
    SELECT PautanProgram
    FROM program
    WHERE IDProgram='$idProgram'
")->fetch_assoc();

/* SAFETY CHECK */
$link = isset($program['PautanProgram']) ? $program['PautanProgram'] : '';

if(empty($link)){
    die("Link program tidak diset oleh penganjur.");
}

/* =================================================================
   ✨ DI SINI PERUBAHANNYA (LOGIK SISTEM KEKAL, TUKAR METHOD REDIRECT)
   =================================================================
   1. Pautan program telah pun dibuka di tab baharu oleh JavaScript di program_detail.php.
   2. Halaman ini hanya perlu melakukan pendaftaran di database dan terus redirect ke dashboard.php.
*/
header("Location: dashboard.php");
exit();
?>