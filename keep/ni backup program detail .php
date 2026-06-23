<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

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
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $data['NamaProgram']; ?></title>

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
}

.back{
    background:#64748b;
    margin-right:10px;
}
</style>
</head>

<body>

<div class="container">

<img src="../uploads/<?php echo $data['Gambar']; ?>" class="banner">

<div class="content">

<h1><?php echo $data['NamaProgram']; ?></h1>

<div class="meta">
📅 <?php echo $data['TarikhProgram']; ?><br>
🕒 <?php echo $data['MasaProgram']; ?><br>
📍 <?php echo $data['Lokasi']; ?><br>
📂 <?php echo $data['NamaKategori'] ?? 'Tiada Kategori'; ?>
</div>

<div class="desc">
<?php echo nl2br($data['Deskripsi']); ?>
</div>

<a href="dashboard.php" class="btn back">Kembali</a>

<a href="program_detail.php?id=<?php echo $data['IDProgram']; ?>"
   class="btn">
   Lihat Butiran
</a>

</div>

</div>

</body>
</html>