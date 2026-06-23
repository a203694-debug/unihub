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
    SELECT *
    FROM pendaftaran
    WHERE IDPengguna='$userId'
    AND IDProgram='$idProgram'
");

if($check->num_rows == 0){

    $idPendaftaran = "PD".time();

    $conn->query("
        INSERT INTO pendaftaran
        (
            IDPendaftaran,
            IDPengguna,
            IDProgram
        )
        VALUES
        (
            '$idPendaftaran',
            '$userId',
            '$idProgram'
        )
    ");
}

/* GET PROGRAM LINK */
$program = $conn->query("
    SELECT PautanProgram
    FROM program
    WHERE IDProgram='$idProgram'
");

$data = $program->fetch_assoc();

/* REDIRECT TO GOOGLE FORM */
header("Location: ".$data['PautanProgram']);
exit();
?>