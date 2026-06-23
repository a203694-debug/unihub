<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$userId = $_SESSION['IDPengguna'];

$result = $conn->query("
    SELECT p.*, d.IDPendaftaran,
           d.StatusKehadiran,
           d.Feedback,
           d.TarikhDaftar
    FROM pendaftaran d
    JOIN program p
    ON d.IDProgram = p.IDProgram
    WHERE d.IDPengguna='$userId'
    ORDER BY d.TarikhDaftar DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Programs</title>

<style>

body{
    font-family:'Segoe UI',sans-serif;
    background:#f1f5f9;
    margin:0;
    padding:30px;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:30px;
}

.title{
    font-size:28px;
    font-weight:700;
}

.back-btn{
    background:#64748b;
    color:white;
    text-decoration:none;
    padding:10px 16px;
    border-radius:10px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(350px,1fr));
    gap:20px;
}

.card{
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.card img{
    width:100%;
    height:180px;
    object-fit:cover;
}

.content{
    padding:20px;
}

.content h3{
    margin-top:0;
}

.meta{
    color:#64748b;
    line-height:1.8;
    margin-bottom:15px;
}

.badge{
    display:inline-block;
    padding:6px 12px;
    border-radius:30px;
    font-size:12px;
    font-weight:600;
}

.hadir{
    background:#dcfce7;
    color:#166534;
}

.tidak{
    background:#fee2e2;
    color:#991b1b;
}

.belum{
    background:#fef3c7;
    color:#92400e;
}

.btn{
    display:inline-block;
    padding:10px 15px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    margin-top:10px;
}

.attendance{
    background:#3b82f6;
}

.feedback{
    background:#10b981;
}

.done{
    color:#16a34a;
    font-weight:bold;
}

</style>
</head>

<body>

<div class="header">

<h1 class="title">
📋 My Programs
</h1>

<a href="dashboard.php" class="back-btn">
⬅ Dashboard
</a>

</div>

<div class="grid">

<?php while($row = $result->fetch_assoc()){ ?>

<div class="card">

<img src="../uploads/<?php echo $row['Gambar']; ?>">

<div class="content">

<h3>
<?php echo $row['NamaProgram']; ?>
</h3>

<div class="meta">

📅 <?php echo $row['TarikhProgram']; ?><br>

📍 <?php echo $row['Lokasi']; ?><br>

📝 Registered:
<?php echo $row['TarikhDaftar']; ?>

</div>

<?php

$status = $row['StatusKehadiran'];

if($status=="Hadir"){
    echo "<span class='badge hadir'>✔ Hadir</span>";
}
elseif($status=="Tidak Hadir"){
    echo "<span class='badge tidak'>✖ Tidak Hadir</span>";
}
else{
    echo "<span class='badge belum'>⏳ Belum Isi</span>";
}

?>

<br><br>

<?php

if($status=="Belum Isi"){
?>

<a class="btn attendance"
href="attendance.php?id=<?php echo $row['IDPendaftaran']; ?>">
📝 Isi Kehadiran
</a>

<?php
}
?>

<?php

if($status=="Hadir" && empty($row['Feedback'])){
?>

<a class="btn feedback"
href="feedback.php?id=<?php echo $row['IDPendaftaran']; ?>">
⭐ Beri Feedback
</a>

<?php
}
?>

<?php

if(!empty($row['Feedback'])){
?>

<div class="done">

✔ Feedback dihantar

</div>

<?php
}
?>

</div>
</div>

<?php } ?>

</div>

</body>
</html>