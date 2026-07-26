<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Admin"){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

// UPDATE STATUS
$conn->query("UPDATE program SET StatusProgram='Aktif' WHERE IDProgram='$id'");

// GET PROGRAM + USER
$data = $conn->query("
    SELECT NamaProgram, IDPenganjur 
    FROM program 
    WHERE IDProgram='$id'
")->fetch_assoc();

$namaProgram = $data['NamaProgram'];
$user = $data['IDPenganjur'];

// MESSAGE (DETAIL)
$namaProgramSafe = htmlspecialchars($namaProgram);
$msg = "✅ Program '$namaProgram' telah DITERIMA & DILULUSKAN oleh PentadbirS.";
$msgEscaped = mysqli_real_escape_string($conn, $msg);

// INSERT NOTIFICATION
$idNotif = uniqid("NTF");
$conn->query("
    INSERT INTO notifikasi (IDNotifikasi, IDPengguna, Mesej, StatusBaca, TarikhHantar) 
    VALUES ('$idNotif', '$user', '$msgEscaped', 'Belum Baca', NOW())
");

header("Location: dashboard.php");
exit();
?>