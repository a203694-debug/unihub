<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$userId = $_SESSION['IDPengguna'];

/* ==========================================
   LOGIK PAGINASI (HADKAN 9 PROGRAM SEHALAMAN)
   ========================================== */
$had_sepage = 9; // Set maksimum 9 program sepage
$halaman_sekarang = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if($halaman_sekarang < 1) { $halaman_sekarang = 1; }
$offset = ($halaman_sekarang - 1) * $had_sepage;

// 1. Dapatkan jumlah keseluruhan program yang didaftar oleh user ini
$total_query = $conn->query("SELECT COUNT(*) AS total FROM pendaftaran WHERE IDPengguna='$userId'");
$total_row = $total_query->fetch_assoc();
$jumlah_rekod = $total_row['total'];
$jumlah_halaman = ceil($jumlah_rekod / $had_sepage);

// 2. Tarik data program dengan had LIMIT dan OFFSET mengikut halaman semasa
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
    LIMIT $had_sepage OFFSET $offset
");
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UniHub : Program Didaftar</title>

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
        background: #f8fafc;
        margin: 0;
        padding: 40px 20px;
        color: #0f172a;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* HEADER */
    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 20px;
    }

    .title {
        font-family: 'Playfair Display', serif;
        font-size: 32px;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
    }

    .back-btn {
        background: white;
        color: #475569;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }

    .back-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
        transform: translateX(-2px);
    }

    /* GRID SUSUNAN KAD (Max 9 Kad) */
    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
        gap: 24px;
        margin-bottom: 40px;
    }

    /* CARD DESIGN */
    .card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 10px 15px -3px rgba(0, 0, 0, 0.03);
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 25px -5px rgba(0, 0, 0, 0.06);
    }

    .img-wrapper {
        width: 100%;
        height: 170px;
        overflow: hidden;
        background: #f1f5f9;
    }

    .card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .card:hover img {
        transform: scale(1.03);
    }

    .content {
        padding: 24px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .content h3 {
        font-family: 'Playfair Display', serif;
        margin-top: 0;
        margin-bottom: 12px;
        font-size: 19px;
        color: #0f172a;
        line-height: 1.4;
    }

    .meta {
        color: #64748b;
        line-height: 1.7;
        margin-bottom: 20px;
        font-size: 13px;
        font-weight: 500;
    }

    .meta div {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 6px;
    }

    .meta i {
        font-size: 15px;
        color: #475569;
    }

    /* BADGES STATUS */
    .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 12px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        align-self: flex-start;
    }

    .hadir { background: #dcfce7; color: #15803d; }
    .tidak { background: #fee2e2; color: #b91c1c; }
    .belum { background: #fef3c7; color: #b45309; }

    /* BUTTONS */
    .btn-action-zone {
        margin-top: auto;
        padding-top: 15px;
    }

    .btn-attend {
        display: block;
        text-align: center;
        background: #1e3a8a;
        color: white;
        padding: 11px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.2s;
        box-shadow: 0 4px 10px rgba(30, 58, 138, 0.15);
    }

    .btn-attend:hover {
        background: #1d4ed8;
    }

    .btn-feedback {
        display: block;
        text-align: center;
        background: #10b981;
        color: white;
        padding: 11px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        transition: all 0.2s;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.15);
    }

    .btn-feedback:hover {
        background: #059669;
    }

    .state-info {
        display: inline-block;
        padding: 8px 12px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        width: 100%;
        text-align: center;
    }

    .state-waiting { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
    .state-locked { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

    .done {
        color: #10b981;
        font-weight: 700;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 6px;
        justify-content: center;
        background: #f0fdf4;
        padding: 10px;
        border-radius: 8px;
        border: 1px solid #bbf7d0;
    }

    /* UI NAVIGATION PAGINASI */
    .pagination {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 8px;
        margin-top: 20px;
    }

    .page-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 6px;
        border-radius: 10px;
        background: white;
        color: #475569;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        border: 1px solid #e2e8f0;
        transition: all 0.2s;
    }

    .page-link:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #cbd5e1;
    }

    .page-link.active {
        background: #1e3a8a;
        color: white;
        border-color: #1e3a8a;
        box-shadow: 0 4px 10px rgba(30, 58, 138, 0.2);
    }

    .page-link.disabled {
        background: #f1f5f9;
        color: #cbd5e1;
        cursor: not-allowed;
        pointer-events: none;
    }
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h1 class="title">📋 Program Didaftar</h1>
        <a href="dashboard.php" class="back-btn"><i class='bx bx-arrow-back'></i> Kembali</a>
    </div>

    <div class="grid">
    <?php if($result->num_rows > 0) { ?>
        <?php while($row = $result->fetch_assoc()){ ?>

            <div class="card">
                <div class="img-wrapper">
                    <img src="../uploads/<?php echo $row['Gambar']; ?>" alt="Gambar Program">
                </div>

                <div class="content">
                    <h3><?php echo htmlspecialchars($row['NamaProgram']); ?></h3>

                    <div class="meta">
                        <div><i class='bx bx-calendar'></i> <?php echo htmlspecialchars($row['TarikhProgram']); ?></div>
                        <div><i class='bx bx-map'></i> <?php echo htmlspecialchars($row['Lokasi']); ?></div>
                        <div><i class='bx bx-time-five'></i> Didaftar: <?php echo htmlspecialchars($row['TarikhDaftar']); ?></div>
                    </div>

                    <?php
                    $status = $row['StatusKehadiran'];
                    if($status == "Hadir"){
                        echo "<span class='badge hadir'><i class='bx bx-check-circle'></i> Hadir</span>";
                    } elseif($status == "Tidak Hadir") {
                        echo "<span class='badge tidak'><i class='bx bx-x-circle'></i> Tidak Hadir</span>";
                    } else {
                        echo "<span class='badge belum'><i class='bx bx-time'></i> Belum Isi</span>";
                    }
                    ?>

                    <div class="btn-action-zone">
                        <?php if($status == "Belum Isi"){ ?>
                            <?php if($row['TarikhProgram'] <= date('Y-m-d')){ ?>
                                <a href="attendance.php?id=<?= $row['IDPendaftaran'] ?>" class="btn-attend">
                                    ✅ Isi Kehadiran
                                </a>
                            <?php } else { ?>
                                <span class="state-info state-waiting">
                                    ⏳ Menunggu Program Berlangsung
                                </span>
                            <?php } ?>
                        <?php } ?>

                        <?php if($status == "Hadir" && empty($row['Feedback'])){ ?>
                            <?php if($row['TarikhProgram'] <= date('Y-m-d') && $row['StatusKehadiran'] == 'Hadir'){ ?>
                                <a href="feedback.php?id=<?= $row['IDPendaftaran'] ?>" class="btn-feedback">
                                    ⭐ Berikan Maklum Balas
                                </a>
                            <?php } else { ?>
                                <span class="state-info state-locked">
                                    🔒 Maklum Balas Belum Dibuka
                                </span>
                            <?php } ?>
                        <?php } ?>

                        <?php if(!empty($row['Feedback'])){ ?>
                            <div class="done">
                                <i class='bx bx-badge-check'></i> Maklum Balas Dihantar
                            </div>
                        <?php } ?>
                    </div>

                </div>
            </div>

        <?php } ?>
    <?php } else { ?>
        <p style="grid-column: 1/-1; text-align: center; color: #64748b; padding: 40px;">Anda belum mendaftar mana-mana program buat masa ini.</p>
    <?php } ?>
    </div>

    <?php if($jumlah_halaman > 1) { ?>
        <div class="pagination">
            <a href="?page=<?= ($halaman_sekarang - 1) ?>" class="page-link <?= ($halaman_sekarang <= 1) ? 'disabled' : '' ?>">
                <i class='bx bx-chevron-left'></i>
            </a>

            <?php for($i = 1; $i <= $jumlah_halaman; $i++) { ?>
                <a href="?page=<?= $i ?>" class="page-link <?= ($halaman_sekarang == $i) ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php } ?>

            <a href="?page=<?= ($halaman_sekarang + 1) ?>" class="page-link <?= ($halaman_sekarang >= $jumlah_halaman) ? 'disabled' : '' ?>">
                <i class='bx bx-chevron-right'></i>
            </a>
        </div>
    <?php } ?>

</div>

</body>
</html>