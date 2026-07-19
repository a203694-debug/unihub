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
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Lihat Pengguna | UniHub</title>

<style>
/* SELARASKAN FONT ASAS SANS-SERIF UNTUK ELEMEN BIASA */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
}

body {
    background: #f4f6f9;
    padding: 40px;
    color: #333333;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
}

/* REKAAN KAD MAKLUMAT YANG PREMIUM */
.card {
    width: 100%;
    max-width: 550px;
    background: white;
    padding: 40px;
    border-radius: 14px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    border: 1px solid #e2e8f0;
}

/* TAJUK MENGGUNAKAN TIMES NEW ROMAN JALUR SERIF */
h2 {
    margin-bottom: 25px;
    color: #10224d;
    font-family: 'Times New Roman', Times, serif !important;
    font-size: 28px;
    font-weight: 700;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 10px;
}

/* BARISAN MAKLUMAT */
.row {
    margin-bottom: 16px;
    padding: 14px 16px;
    background: #f8fafc;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 15px;
}

.label {
    font-weight: 700;
    color: #475569;
}

.value {
    color: #0f172a;
    font-weight: 500;
}

/* BADGES UNTUK PERANAN */
.role {
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
}

.role.admin {
    background: #fee2e2;
    color: #ef4444;
}

.role.penganjur {
    background: #e0f2fe;
    color: #0284c7;
}

.role.pelajar {
    background: #dcfce7;
    color: #16a34a;
}

/* BUTANG KEMBALI */
.back {
    display: block;
    text-align: center;
    margin-top: 30px;
    background: #ffffff;
    color: #333333;
    padding: 12px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    border: 1px solid #cbd5e1;
    box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    transition: background 0.2s;
}

.back:hover {
    background: #f4f6f9;
}
</style>
</head>

<body>

<div class="card">

    <h2>👤 Maklumat Pengguna</h2>

    <div class="row">
        <span class="label">ID Pengguna:</span> 
        <span class="value">#<?php echo htmlspecialchars($user['IDPengguna']); ?></span>
    </div>

    <div class="row">
        <span class="label">Nama:</span> 
        <span class="value"><?php echo htmlspecialchars($user['nama']); ?></span>
    </div>

    <div class="row">
        <span class="label">Emel:</span> 
        <span class="value"><?php echo htmlspecialchars($user['emel']); ?></span>
    </div>

    <div class="row">
        <span class="label">Peranan:</span> 
        <span class="value">
            <?php
            $role = $user['peranan'];
            if($role == "Admin") {
                echo "<span class='role admin'>Admin</span>";
            } elseif($role == "Penganjur") {
                echo "<span class='role penganjur'>Penganjur</span>";
            } else {
                echo "<span class='role pelajar'>Pelajar</span>";
            }
            ?>
        </span>
    </div>

    <a href="pengguna.php" class="back">⬅ Kembali ke Senarai</a>

</div>

</body>
</html>