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
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Maklumat Program | UniHub</title>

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
    padding: 40px 20px;
    color: #333333;
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
}

/* KOTAK PAPARAN MAKLUMAT UTAMA */
.box {
    width: 100%;
    max-width: 750px;
    background: white;
    padding: 45px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.04);
    border: 1px solid #e2e8f0;
}

/* TAJUK PROGRAM MENGGUNAKAN TIMES NEW ROMAN JALUR SERIF ELEGAN */
h2 {
    color: #10224d;
    font-family: 'Times New Roman', Times, serif !important;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 30px;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 15px;
    line-height: 1.3;
}

/* SUSUNAN GRID BUTIRAN INFO */
.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 25px;
}

.info {
    font-size: 15px;
    line-height: 1.6;
    color: #334155;
}

.info b {
    color: #64748b;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: block;
    margin-bottom: 4px;
}

/* DESKRIPSI MERENTASI PENUH GRID */
.info.full-width {
    grid-column: span 2;
    background: #f8fafc;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    margin-top: 10px;
}

/* ADAPTASI RESPONSIF JIKA SKRIN KECIL */
@media (max-width: 600px) {
    .info-grid { grid-template-columns: 1fr; }
    .info.full-width { grid-column: span 1; }
}

/* BAHAGIAN BUTANG TINDAKAN */
.btn-container {
    display: flex;
    gap: 12px;
    margin-top: 35px;
    border-top: 1px solid #f1f5f9;
    padding-top: 25px;
}

.btn {
    padding: 12px 24px;
    text-decoration: none;
    border-radius: 8px;
    color: white;
    font-size: 14px;
    font-weight: 700;
    text-align: center;
    transition: opacity 0.2s, transform 0.1s;
}

.btn:hover {
    opacity: 0.9;
}

.btn:active {
    transform: scale(0.98);
}

.approve { background: #10b981; flex: 2; }
.reject { background: #ef4444; flex: 2; }
.back { 
    background: #ffffff; 
    color: #475569; 
    border: 1px solid #cbd5e1; 
    flex: 1; 
}
.back:hover { background: #f8fafc; }
</style>
</head>
<body>

<div class="box">
    <h2><?php echo htmlspecialchars($data['NamaProgram']); ?></h2>

    <div class="info-grid">
        <div class="info">
            <b>Penganjur</b> 
            <?php echo htmlspecialchars($data['nama']); ?>
        </div>
        
        <div class="info">
            <b>Tarikh Program</b> 
            <?php echo date('d/m/Y', strtotime($data['TarikhProgram'])); ?>
        </div>
        
        <div class="info">
            <b>Masa</b> 
            <?php echo htmlspecialchars($data['MasaProgram']); ?>
        </div>
        
        <div class="info">
            <b>Lokasi / Tempat</b> 
            <?php echo htmlspecialchars($data['Lokasi']); ?>
        </div>
        
        <div class="info full-width">
            <b>Pautan / Link Program</b> 
            <?php if(!empty($data['PautanProgram'])) { ?>
                <a href="<?php echo htmlspecialchars($data['PautanProgram']); ?>" target="_blank" style="color: #3b82f6; text-decoration: none; font-weight: 600;">
                    <?php echo htmlspecialchars($data['PautanProgram']); ?> 🔗
                </a>
            <?php } else { echo "-"; } ?>
        </div>
        
        <div class="info full-width">
            <b>Deskripsi Program</b>
            <p style="white-space: pre-line; color: #0f172a; margin-top: 5px;"><?php echo htmlspecialchars($data['Deskripsi']); ?></p>
        </div>
    </div>

    <div class="btn-container">
        <a class="btn back" href="dashboard.php">Kembali</a>
        <a class="btn approve" href="approve.php?id=<?php echo $data['IDProgram']; ?>">Approve</a>
        <a class="btn reject" href="reject.php?id=<?php echo $data['IDProgram']; ?>">Reject</a>
    </div>
</div>

</body>
</html>