<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Admin"){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

$user = $conn->query("
    SELECT * FROM pengguna 
    WHERE IDPengguna='$id'
")->fetch_assoc();

if(!$user){
    die("User not found");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View User</title>

<style>
body{
    font-family:Segoe UI;
    background:#f1f5f9;
    padding:40px;
}

.card{
    max-width:500px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:15px;
    box-shadow:0 6px 20px rgba(0,0,0,0.08);
}

h2{
    margin-bottom:20px;
}

.row{
    margin-bottom:12px;
    padding:10px;
    background:#f8fafc;
    border-radius:10px;
}

.label{
    font-weight:bold;
    color:#475569;
}

.back{
    display:inline-block;
    margin-top:20px;
    background:#4f46e5;
    color:white;
    padding:10px 15px;
    border-radius:10px;
    text-decoration:none;
}
</style>
</head>

<body>

<div class="card">

    <h2>👤 User Details</h2>

    <div class="row"><span class="label">Nama:</span> <?php echo $user['nama']; ?></div>
    <div class="row"><span class="label">Email:</span> <?php echo $user['emel']; ?></div>
    <div class="row"><span class="label">Peranan:</span> <?php echo $user['peranan']; ?></div>
    <div class="row"><span class="label">ID Pengguna:</span> <?php echo $user['IDPengguna']; ?></div>

    <a href="pengguna.php" class="back">⬅ Back</a>

</div>

</body>
</html>