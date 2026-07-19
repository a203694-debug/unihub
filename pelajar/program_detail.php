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
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($data['NamaProgram']); ?></title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<style>
    * {
        box-sizing: border-box;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    body {
        /* KEMBALI KE ASAL: Latar belakang cerah macam UI dashboard lain */
        background: #f8fafc;
        margin: 0;
        padding: 40px 20px;
        min-height: 100vh;
        color: #0f172a;
    }

    .container {
        /* TUKAR DI SINI: Kotak dikecilkan lagi ke 720px biar lebih compact */
        max-width: 720px;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06); 
        border: 1px solid #e2e8f0;
    }

    /* BANNER IMAGE WITH GRADIENT OVERLAY */
    .banner-wrapper {
        position: relative;
        width: 100%;
        height: 320px; /* Diturunkan sikit ketinggian banner supaya seimbang */
        overflow: hidden;
        background: #000;
    }

    .banner {
        width: 100%;
        height: 100%;
        object-fit: cover;
        opacity: 0.95;
        transition: transform 0.5s ease;
    }

    .banner-wrapper:hover .banner {
        transform: scale(1.03);
    }

    .banner-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100px;
        background: linear-gradient(to top, rgba(255,255,255,1) 0%, rgba(255,255,255,0) 100%);
    }

    .content {
        padding: 32px; /* Kecilkan padding dalam sikit */
    }

    h1 {
        font-family: 'Playfair Display', serif;
        font-size: 28px; /* Dikecilkan sepadan dengan saiz kotak baru */
        font-weight: 700;
        margin: 0 0 20px 0;
        color: #0f172a;
        line-height: 1.3;
    }

    /* INFO GRID */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr); /* Susun 2 lajur kemas */
        gap: 12px;
        margin-bottom: 24px;
    }

    .info-card {
        background: #f8fafc;
        border: 1px solid #edf2f7;
        padding: 12px 16px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .info-card i {
        font-size: 20px;
        color: #1e3a8a; /* Warna biru asal dashboard */
        background: #eff6ff; 
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }

    .info-details label {
        display: block;
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 1px;
    }

    .info-details span {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    /* SEPARATOR LINE */
    .separator {
        height: 1px;
        background: #e2e8f0;
        margin: 24px 0;
    }

    .section-label {
        font-size: 11px;
        font-weight: 700;
        color: #1e3a8a; 
        text-transform: uppercase;
        letter-spacing: 1px;
        margin-bottom: 10px;
        display: block;
    }

    /* DESCRIPTION AREA */
    .desc {
        font-size: 14px; 
        line-height: 1.7;
        color: #475569;
        text-align: justify;
    }

    /* ALERT BOX */
    .registered-alert {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        padding: 14px 18px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-top: 24px;
        margin-bottom: 10px;
    }

    /* BUTTON CONTROLS */
    .action-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 32px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .btn-group {
        display: flex;
        gap: 10px;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 12px 24px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.2s;
        cursor: pointer;
    }

    .btn-primary {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.15);
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(30, 58, 138, 0.25);
    }

    .btn-secondary {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e2e8f0;
    }

    .btn-secondary:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .btn-back {
        background: white;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }

    .btn-back:hover {
        background: #f8fafc;
        color: #0f172a;
        transform: translateX(-2px);
    }

    @media(max-width: 600px) {
        .banner-wrapper { height: 180px; }
        .content { padding: 20px; }
        h1 { font-size: 22px; }
        .info-grid { grid-template-columns: 1fr; }
        .action-row { flex-direction: column-reverse; align-items: stretch; }
        .btn-group { flex-direction: column; }
        .btn { justify-content: center; }
    }
</style>
</head>

<body>

<div class="container">

    <div class="banner-wrapper">
        <img src="../uploads/<?php echo htmlspecialchars($data['Gambar']); ?>" class="banner" alt="Gambar Program">
        <div class="banner-overlay"></div>
    </div>

    <div class="content">

        <h1><?php echo htmlspecialchars($data['NamaProgram']); ?></h1>

        <div class="info-grid">
            <div class="info-card">
                <i class='bx bx-calendar'></i>
                <div class="info-details">
                    <label>Tarikh Program</label>
                    <span><?php echo date('d M Y', strtotime($data['TarikhProgram'])); ?></span>
                </div>
            </div>
            
            <div class="info-card">
                <i class='bx bx-time-five'></i>
                <div class="info-details">
                    <label>Masa</label>
                    <span><?php echo date('h:i A', strtotime($data['MasaProgram'])); ?></span>
                </div>
            </div>

            <div class="info-card">
                <i class='bx bx-map'></i>
                <div class="info-details">
                    <label>Lokasi</label>
                    <span><?php echo htmlspecialchars($data['Lokasi']); ?></span>
                </div>
            </div>

            <div class="info-card">
                <i class='bx bx-category'></i>
                <div class="info-details">
                    <label>Kategori</label>
                    <span><?php echo htmlspecialchars(isset($data['NamaKategori']) ? $data['NamaKategori'] : 'Umum'); ?></span>
                </div>
            </div>
        </div>

        <div class="separator"></div>

        <span class="section-label">Tentang Program</span>
        <div class="desc">
            <?php echo nl2br(htmlspecialchars($data['Deskripsi'])); ?>
        </div>

        <div class="action-row">
            
            <a class="btn btn-back" href="javascript:history.back()">
                <i class='bx bx-arrow-back'></i> Kembali
            </a>

            <div class="btn-group">
                <?php if(!$already){ ?>

                    <a href="register_program.php?id=<?= $id ?>" class="btn btn-primary" onclick="return registerAndOpen(<?php echo htmlspecialchars(json_encode(isset($data['PautanProgram']) ? $data['PautanProgram'] : ''), ENT_QUOTES, 'UTF-8'); ?>)">
                        <i class='bx bx-check-shield'></i> Sahkan & Daftar Program
                    </a>

                <?php } else { ?>

                    <div style="width: 100%;">
                        <div class="registered-alert">
                            <i class='bx bx-check-circle'></i> Anda sudah mendaftar slot.
                        </div>
                        <a class="btn btn-secondary" style="width: 100%;" href="my_registration.php">
                            <i class='bx bx-list-ul'></i> Program Saya
                        </a>
                    </div>

                <?php } ?>
            </div>

        </div>

    </div>

</div>

<script>
function registerAndOpen(pautan) {
    if (confirm('Adakah anda pasti mahu mendaftar untuk program ini?')) {
        if (pautan && pautan.trim() !== '') {
            window.open(pautan, '_blank');
        } else {
            alert('Amaran: Pautan program tidak disediakan oleh penganjur.');
        }
        return true;
    }
    return false;
}
</script>
</body>
</html>