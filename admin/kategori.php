<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Admin"){
    header("Location: ../login.php");
    exit();
}

/* ADD CATEGORY */
if(isset($_POST['tambah'])){
    $nama = $_POST['nama'];
    $conn->query("INSERT INTO kategori_program (NamaKategori) VALUES ('$nama')");
    header("Location: kategori.php");
}

/* DELETE CATEGORY */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM kategori_program WHERE IDKategori='$id'");
    header("Location: kategori.php");
}

$data = $conn->query("SELECT * FROM kategori_program ORDER BY IDKategori DESC");

function getIcon($name){
    $name = strtolower($name);

    if(strpos($name,'sukan') !== false) return "🏀";
    if(strpos($name,'akademik') !== false) return "📚";
    if(strpos($name,'kesenian') !== false) return "🎨";
    if(strpos($name,'teknologi') !== false) return "💻";
    if(strpos($name,'sukarelawan') !== false) return "🤝";

    return "📂";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Urus Kategori</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    display:flex;
    background:#f8fafc;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    height:100vh;
    background:linear-gradient(180deg,#0f172a,#1e293b);
    color:white;
    padding:25px;
    position:fixed;
}

.logo{
    font-size:24px;
    font-weight:bold;
    margin-bottom:40px;
}

.menu a{
    display:block;
    padding:14px 18px;
    color:#cbd5e1;
    text-decoration:none;
    border-radius:12px;
    margin-bottom:12px;
    transition:0.3s;
}

.menu a:hover,
.menu a.active{
    background:#6366f1;
    color:white;
}

.logout{
    position:absolute;
    bottom:30px;
    width:80%;
    background:#ef4444;
    text-align:center;
    padding:12px;
    border-radius:12px;
    color:white;
    text-decoration:none;
}

/* MAIN */
.main{
    margin-left:250px;
    width:calc(100% - 250px);
    padding:40px;
}

/* HEADER */
.header{
    margin-bottom:30px;
}

.header h2{
    font-size:30px;
    color:#1e293b;
}

.header p{
    color:#64748b;
    margin-top:8px;
}

/* FORM */
.form-box{
    background:white;
    padding:18px;
    border-radius:18px;
    display:flex;
    gap:12px;
    margin-bottom:30px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

.form-box input{
    flex:1;
    padding:14px;
    border:1px solid #ddd;
    border-radius:12px;
    font-size:14px;
}

.btn{
    background:#3b82f6;
    color:white;
    border:none;
    padding:14px 18px;
    border-radius:12px;
    cursor:pointer;
    font-weight:600;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
    gap:25px;
}

/* CARD */
.card{
    background:white;
    border-radius:20px;
    padding:30px 20px;
    text-align:center;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
    min-height:240px;

    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;

    transition:0.3s;
}

.card:hover{
    transform:translateY(-6px);
}

.icon{
    width:75px;
    height:75px;
    border-radius:18px;
    background:#eef2ff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:38px;
    margin-bottom:18px;
}

.card h4{
    font-size:18px;
    color:#0f172a;
    margin-bottom:18px;
}

/* DELETE */
.delete-btn{
    background:#ef4444;
    color:white;
    padding:10px 18px;
    border-radius:12px;
    text-decoration:none;
    font-size:14px;
    font-weight:600;
    transition:0.3s;
}

.delete-btn:hover{
    background:#dc2626;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">🎓 UniHub</div>

    <div class="menu">
        <a href="dashboard.php" >Urus Program</a>
    <a href="pengguna.php">Urus Pengguna</a>
    <a href="kategori.php" class="active">Urus Kategori</a>
    </div>

    <a href="../logout.php" class="logout"> Log Keluar</a>
</div>

<!-- MAIN -->
<div class="main">

    <div class="header">
        <h2>Kategori Program</h2>
        <p>Urus kategori untuk memudahkan carian pelajar</p>
    </div>

    <!-- ADD CATEGORY -->
    <form method="POST" class="form-box">
        <input type="text" name="nama" placeholder="Tambah kategori baru..." required>
        <button class="btn" name="tambah">+ Tambah</button>
    </form>

    <!-- CATEGORY GRID -->
    <div class="grid">

        <?php while($row = $data->fetch_assoc()) { ?>
        <div class="card">

            <div class="icon">
                <?php echo getIcon($row['NamaKategori']); ?>
            </div>

            <h4><?php echo $row['NamaKategori']; ?></h4>

            <a class="delete-btn"
               href="?delete=<?php echo $row['IDKategori']; ?>"
               onclick="return confirm('Padam kategori ini?')">
               Delete
            </a>

        </div>
        <?php } ?>

    </div>

</div>

</body>
</html>