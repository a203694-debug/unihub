<?php
include '../config/db.php';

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
$msg = "✅ Program '$namaProgram' telah diluluskan oleh admin.";

// INSERT NOTIFICATION
$conn->query("
    INSERT INTO notifikasi (IDPengguna, Mesej, StatusBaca) 
    VALUES ('$user', '$msg', 'Belum Baca')
");

header("Location: dashboard.php");
?>