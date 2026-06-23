<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

/* GET ID */
$id = $_GET['id'];

/* =========================
   HANDLE FORM SUBMIT
========================= */
if(isset($_POST['submit'])){

    $status = $_POST['hadir'];

    $conn->query("
        UPDATE pendaftaran
        SET StatusKehadiran='$status'
        WHERE IDPendaftaran='$id'
    ");

    header("Location: my_registration.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance</title>

<style>
body{
    font-family:Segoe UI;
    background:#f1f5f9;
    padding:40px;
}

.box{
    max-width:500px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
}

select{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid #ddd;
}

button{
    margin-top:15px;
    width:100%;
    padding:12px;
    border:none;
    background:#3b82f6;
    color:white;
    border-radius:10px;
    cursor:pointer;
}
</style>

</head>

<body>

<div class="box">

<h2>📌 Isi Kehadiran</h2>

<form method="POST">

    <select name="hadir" required>
        <option value="Hadir">Hadir</option>
        <option value="Tidak Hadir">Tidak Hadir</option>
    </select>

    <button type="submit" name="submit">
        Simpan
    </button>

</form>

</div>

</body>
</html>