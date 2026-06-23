<?php
session_start();
include '../config/db.php';

$userId = $_SESSION['IDPengguna'];
$programId = $_GET['id'];

/* CHECK DUPLICATE */
$check = $conn->query("
    SELECT *
    FROM simpan_program
    WHERE IDPengguna='$userId'
    AND IDProgram='$programId'
");

if($check->num_rows == 0){

    $idSimpan = "SP" . uniqid();

    $conn->query("
        INSERT INTO simpan_program
        (IDSimpan, IDPengguna, IDProgram, TarikhSimpan)
        VALUES
        ('$idSimpan','$userId','$programId',NOW())
    ");
}

header("Location: saved_program.php");
exit();
?>