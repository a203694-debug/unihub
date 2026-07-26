<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Admin"){
    header("Location: ../login.php");
    exit();
}

/* ADD CATEGORY */
if(isset($_POST['tambah'])){
    $nama = $conn->real_escape_string($_POST['nama']);
    // IDKategori is varchar(25) with format KATxx — find next number
    $result = $conn->query("SELECT IDKategori FROM kategori_program WHERE IDKategori LIKE 'KAT%' ORDER BY IDKategori DESC LIMIT 1");
    $nextNum = 1;
    if($result && $row = $result->fetch_assoc()){
        $nextNum = intval(substr($row['IDKategori'], 3)) + 1;
    }
    $nextId = 'KAT' . str_pad($nextNum, 2, '0', STR_PAD_LEFT);
    if(!$conn->query("INSERT INTO kategori_program (IDKategori, NamaKategori) VALUES ('$nextId', '$nama')")){
        die("INSERT gagal: " . $conn->error);
    }
    header("Location: kategori.php");
    exit();
}

/* DELETE CATEGORY */
if(isset($_GET['delete'])){
    $id = $conn->real_escape_string($_GET['delete']);
    // Remove foreign key references in program table first
    $conn->query("UPDATE program SET IDKategori=NULL WHERE IDKategori='$id'");
    if(!$conn->query("DELETE FROM kategori_program WHERE IDKategori='$id'")){
        die("DELETE gagal: " . $conn->error);
    }
    header("Location: kategori.php");
    exit();
}

$data = $conn->query("SELECT * FROM kategori_program ORDER BY IDKategori DESC");

function getIcon($name){
    $name = strtolower($name);

    if(strpos($name,'akademik') !== false) return "📚";
    if(strpos($name,'sukan') !== false) return "⚽";
    if(strpos($name,'seminar') !== false) return "📢";
    if(strpos($name,'umum') !== false) return "🌐";
    if(strpos($name,'kebudayaan') !== false || strpos($name,'kesenian') !== false || strpos($name,'seni') !== false) return "🎭";
    if(strpos($name,'teknologi') !== false || strpos($name,'inovasi') !== false) return "💻";
    if(strpos($name,'sukarelawan') !== false || strpos($name,'komuniti') !== false) return "🤝";
    if(strpos($name,'kerjaya') !== false) return "💼";
    if(strpos($name,'keagamaan') !== false || strpos($name,'kerohanian') !== false) return "🕌";

    return "📂";
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Urus Kategori | UniHub</title>

<style>
/* FONT ASAS ADALAH SEGOE UI */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
}

body {
    display: flex;
    background: #f4f6f9;
    color: #333333;
}

/* SIDEBAR REKAAN PREMIUM */
.sidebar {
    width: 260px;
    height: 100vh;
    background: #10224d;
    color: white;
    padding: 30px 20px;
    position: fixed;
    box-shadow: 4px 0 10px rgba(0,0,0,0.05);
}

/* LOGO DI SINI SAHAJA MENGGUNAKAN TIMES NEW ROMAN */
.logo {
    font-family: 'Times New Roman', Times, serif !important;
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 40px;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px;
}

.role-badge {
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif !important;
    font-size: 11px;
    font-weight: 600;
    background: rgba(255, 255, 255, 0.15);
    color: #fbbf24;
    padding: 3px 8px;
    border-radius: 12px;
    border: 1px solid rgba(251, 191, 36, 0.4);
    margin-left: 2px;
}

.user-box {
    position: absolute;
    bottom: 85px;
    left: 20px;
    width: calc(100% - 40px);
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 13.5px;
    font-weight: 600;
    color: #ffffff;
    display: flex;
    align-items: center;
    gap: 8px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.menu a {
    display: block;
    padding: 12px 18px;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.2s;
}

.menu a:hover,
.menu a.active {
    background: #ffffff;
    color: #10224d;
}

.logout {
    position: absolute;
    bottom: 30px;
    left: 20px;
    width: calc(100% - 40px);
    background: #ef4444;
    text-align: center;
    padding: 12px;
    border-radius: 8px;
    color: white;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    transition: background 0.2s;
}
.logout:hover { background: #dc2626; }

/* MAIN AREA */
.main {
    margin-left: 260px;
    width: calc(100% - 260px);
    padding: 40px;
}

/* TAJUK UTAMA DI SINI SAHAJA MENGGUNAKAN TIMES NEW ROMAN */
.header {
    margin-bottom: 35px;
}

.header h2 {
    color: #10224d;
    font-family: 'Times New Roman', Times, serif !important;
    font-size: 34px;
    font-weight: 700;
}

.header p {
    color: #64748b;
    font-size: 14px;
    margin-top: 4px;
}

/* KOTAK BORANG INPUT TAMBAH KATEGORI */
.form-box {
    background: white;
    padding: 20px;
    border-radius: 12px;
    display: flex;
    gap: 12px;
    margin-bottom: 35px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    border: 1px solid #e2e8f0;
}

.form-box input {
    flex: 1;
    padding: 12px 16px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
    color: #333333;
    transition: border-color 0.2s;
}

.form-box input:focus {
    outline: none;
    border-color: #10224d;
}

.btn {
    background: #10224d;
    color: white;
    border: none;
    padding: 12px 24px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    font-size: 14px;
    transition: background 0.2s;
}

.btn:hover { background: #1a357a; }

/* KAD GRID KATEGORI */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: white;
    border-radius: 12px;
    padding: 30px 20px;
    text-align: center;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    border: 1px solid #e2e8f0;
    min-height: 220px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    align-items: center;
    transition: transform 0.2s;
}

.card:hover { transform: translateY(-4px); }

.icon {
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin-bottom: 12px;
}

.card h4 {
    font-size: 16px;
    color: #10224d;
    font-weight: 700;
    margin-bottom: 15px;
}

/* BUTANG PADAM */
.delete-btn {
    background: #ffffff;
    color: #ef4444;
    border: 1px solid #fecaca;
    padding: 8px 16px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    width: 100%;
    display: inline-block;
    transition: all 0.2s;
}

.delete-btn:hover {
    background: #ef4444;
    color: #ffffff;
}
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo">🎓 UniHub <span class="role-badge">Pentadbir</span></div>

    <div class="menu">
        <a href="dashboard.php">Urus Program</a>
        <a href="pengguna.php">Urus Pengguna</a>
        <a href="kategori.php" class="active">Urus Kategori</a>
    </div>

    <div class="user-box">
        <span>👤</span> <?php echo htmlspecialchars($_SESSION['nama']); ?>
    </div>
    <a href="../logout.php" class="logout">Log Keluar</a>
</div>

<div class="main">

    <div class="header">
        <h2>Kategori Program</h2>
        <p>Urus kategori untuk memudahkan carian pelajar</p>
    </div>

    <form method="POST" class="form-box">
        <input type="text" name="nama" placeholder="Tambah kategori baru..." required>
        <button class="btn" name="tambah">+ Tambah</button>
    </form>

    <div class="grid">

        <?php while($row = $data->fetch_assoc()) { ?>
        <div class="card">

            <div class="icon">
                <?php echo getIcon($row['NamaKategori']); ?>
            </div>

            <h4><?php echo htmlspecialchars($row['NamaKategori']); ?></h4>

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