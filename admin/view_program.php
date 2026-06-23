<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Admin"){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

$result = $conn->query("
SELECT program.*, pengguna.nama
FROM program
JOIN pengguna ON program.IDPenganjur = pengguna.IDPengguna
WHERE IDProgram='$id'
");

$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>Maklumat Program</title>

<style>
body{
    font-family:Segoe UI;
    background:#f8fafc;
    padding:40px;
}

.box{
    max-width:800px;
    margin:auto;
    background:white;
    padding:30px;
    border-radius:18px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

h2{
    margin-bottom:20px;
}

.info{
    margin:15px 0;
    font-size:16px;
}

.btn{
    padding:12px 18px;
    text-decoration:none;
    border-radius:10px;
    color:white;
    margin-right:10px;
}

.approve{background:#22c55e;}
.reject{background:#ef4444;}
.back{background:#64748b;}
</style>
</head>
<body>

<div class="box">
    <h2><?php echo $data['NamaProgram']; ?></h2>

    <div class="info"><b>Penganjur:</b> <?php echo $data['nama']; ?></div>
    <div class="info"><b>Tarikh:</b> <?php echo $data['TarikhProgram']; ?></div>
    <div class="info"><b>Masa:</b> <?php echo $data['MasaProgram']; ?></div>
    <div class="info"><b>Lokasi:</b> <?php echo $data['Lokasi']; ?></div>
    <div class="info"><b>Pautan:</b> <?php echo $data['PautanProgram']; ?></div>
    <div class="info"><b>Deskripsi:</b><br><?php echo $data['Deskripsi']; ?></div>

    <br>

    <a class="btn approve" href="approve.php?id=<?php echo $data['IDProgram']; ?>">Approve</a>
    <a class="btn reject" href="reject.php?id=<?php echo $data['IDProgram']; ?>">Reject</a>
    <a class="btn back" href="dashboard.php">Back</a>
</div>

</body>
</html>