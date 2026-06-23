<?php
session_start();
include '../config/db.php';

$userId = $_SESSION['IDPengguna'];

$result = $conn->query("
    SELECT p.*, s.IDSimpan
    FROM simpan_program s
    JOIN program p
    ON s.IDProgram = p.IDProgram
    WHERE s.IDPengguna='$userId'
    ORDER BY s.TarikhSimpan DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Program Disimpan</title>

<style>
body{
    font-family:Segoe UI;
    background:#f1f5f9;
    padding:30px;
}

.card{
    background:white;
    padding:20px;
    border-radius:15px;
    margin-bottom:15px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.btn{
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
    color:white;
}

.view{
    background:#4f46e5;
}

.delete{
    background:#ef4444;
}
</style>

</head>
<body>

<h2>💾 Program Disimpan</h2>

<?php while($row = $result->fetch_assoc()){ ?>

<div class="card">

    <h3><?= $row['NamaProgram'] ?></h3>

    <p>
        📅 <?= $row['TarikhProgram'] ?>
    </p>

    <a class="btn view"
       href="program_detail.php?id=<?= $row['IDProgram'] ?>">
       Lihat Butiran
    </a>

    <a class="btn delete"
       href="remove_saved.php?id=<?= $row['IDSimpan'] ?>">
       ❌ Buang
    </a>

</div>

<?php } ?>

</body>
</html>