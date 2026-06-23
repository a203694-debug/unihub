<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$userId = $_SESSION['IDPengguna'];

/* =========================
   GET PROGRAM ID SAFELY
========================= */
$id = isset($_GET['id']) ? $_GET['id'] : '';

if($id == ''){
    die("ID Program tidak sah");
}

/* =========================
   GET PROGRAM DETAILS
========================= */
$result = $conn->query("
    SELECT p.*, k.NamaKategori
    FROM program p
    LEFT JOIN kategori_program k
    ON p.IDKategori = k.IDKategori
    WHERE p.IDProgram='$id'
");

$data = $result->fetch_assoc();

if(!$data){
    die("Program tidak dijumpai");
}

/* =========================
   CHECK IF ALREADY REGISTERED
========================= */
$check = $conn->query("
    SELECT * FROM pendaftaran 
    WHERE IDPengguna='$userId' 
    AND IDProgram='$id'
");

$already = ($check && $check->num_rows > 0);

?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo htmlspecialchars($data['NamaProgram']); ?></title>

<style>
body{
    font-family:'Segoe UI',sans-serif;
    background:#f1f5f9;
    margin:0;
}

.container{
    max-width:900px;
    margin:40px auto;
    background:white;
    border-radius:20px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

.banner{
    width:100%;
    height:350px;
    object-fit:cover;
}

.content{
    padding:30px;
}

h1{
    margin-bottom:10px;
    color:#1e293b;
}

.meta{
    color:#64748b;
    margin-bottom:20px;
    line-height:1.8;
}

.desc{
    line-height:1.8;
    color:#334155;
}

.btn{
    display:inline-block;
    margin-top:25px;
    background:#4f46e5;
    color:white;
    padding:12px 20px;
    border-radius:10px;
    text-decoration:none;
    margin-right:10px;
}

.back{
    background:#64748b;
}
</style>
</head>

<body>

<div class="container">

    <!-- IMAGE -->
    <img src="../uploads/<?php echo htmlspecialchars($data['Gambar']); ?>" class="banner">

    <div class="content">

        <!-- TITLE -->
        <h1><?php echo htmlspecialchars($data['NamaProgram']); ?></h1>

        <!-- META -->
        <div class="meta">
            📅 <?php echo $data['TarikhProgram']; ?><br>
            🕒 <?php echo $data['MasaProgram']; ?><br>
            📍 <?php echo $data['Lokasi']; ?><br>
            📂 <?php echo $data['NamaKategori'] ?? 'Tiada Kategori'; ?>
        </div>

        <!-- DESCRIPTION -->
        <div class="desc">
            <?php echo nl2br($data['Deskripsi']); ?>
        </div>

        <!-- ACTION BUTTONS -->
        <?php if(!$already){ ?>

            <a href="register_program.php?id=<?= $id ?>" class="btn">
   ✅ Daftar Program
</a>

        <?php } else { ?>

            <p style="color:green;font-weight:bold;">
                ✔ Anda sudah mendaftar program ini
            </p>

            <a class="btn" href="my_registration.php">
                📋 Pergi ke Program Saya
            </a>

        <?php } ?>

        <!-- BACK BUTTON -->
        <a class="btn back" href="javascript:history.back()">
            ⬅ Kembali
        </a>

    </div>

</div>

</body>
</html>