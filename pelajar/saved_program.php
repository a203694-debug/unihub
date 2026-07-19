<?php
session_start();
include '../config/db.php';

// Pastikan user dah login, kalau belum redirect ke login
if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$userId = $_SESSION['IDPengguna'];

// Delete program yang dah lepas tarikh
$conn->query("
DELETE s
FROM simpan_program s
JOIN program p
ON s.IDProgram = p.IDProgram
WHERE p.TarikhProgram < CURDATE()
"); 

// Ambil program yang disimpan & belum lepas tarikh
$result = $conn->query("
    SELECT s.*, p.*
    FROM simpan_program s
    JOIN program p
    ON s.IDProgram=p.IDProgram
    WHERE s.IDPengguna='$userId'
    AND p.TarikhProgram >= CURDATE()
");
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UniHub : Program Disimpan</title>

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
        color: #0f172a;
        margin: 0;
        padding: 40px 20px;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* HEADER STYLE PREMIUM */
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
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .title i {
        color: #1e3a8a;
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
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .back-btn:hover {
        background: #f1f5f9;
        color: #0f172a;
        border-color: #cbd5e1;
        transform: translateX(-2px);
    }

    /* GRID SUSUNAN KAD */
    .grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 30px;
    }

    /* MODERN CARD RE-DESIGN */
    .card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 10px 15px -3px rgba(0, 0, 0, 0.03);
        border: 1px solid #e2e8f0;
        display: flex;
        flex-direction: column;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
    }

    .card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08);
        border-color: #cbd5e1;
    }

    .img-wrapper {
        width: 100%;
        height: 180px;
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
        transform: scale(1.05);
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
        font-size: 20px;
        color: #0f172a;
        line-height: 1.4;
    }

    .meta {
        color: #64748b;
        line-height: 1.8;
        margin-bottom: 24px;
        font-size: 13.5px;
        font-weight: 500;
    }

    .meta div {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 6px;
    }

    .meta i {
        font-size: 16px;
        color: #475569;
    }

    /* BUTANG AKSI SAMA RATA */
    .action-buttons {
        display: flex;
        gap: 10px;
        margin-top: auto; 
    }

    .btn {
        flex: 1; 
        padding: 12px;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        text-align: center;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
    }

    .view {
        background: #1e3a8a;
        color: white;
    }

    .view:hover {
        background: #1d4ed8;
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
    }

    .delete {
        background: #fff5f5;
        color: #ef4444;
        border: 1px solid #fee2e2;
    }

    .delete:hover {
        background: #fee2e2;
        color: #dc2626;
    }

    /* EMPTY STATE MINIMALIS & KLASIK */
    .empty-state {
        text-align: center;
        padding: 60px 40px;
        background: white;
        border-radius: 24px;
        color: #64748b;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        border: 1px solid #e2e8f0;
        max-width: 500px;
        margin: 60px auto 0 auto;
    }

    .empty-icon {
        font-size: 54px;
        color: #94a3b8;
        margin-bottom: 16px;
    }

    .empty-state p {
        margin: 0;
        font-size: 15px;
        color: #475569;
    }
</style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1 class="title"><i class='bx bx-bookmark-heart'></i> Program yang Disimpan</h1>
        <a href="dashboard.php" class="back-btn"><i class='bx bx-arrow-back'></i> Kembali</a>
    </div>

    <?php if($result->num_rows > 0){ ?>
        <div class="grid">
        <?php while($row = $result->fetch_assoc()){ ?>

            <div class="card">
                <div class="img-wrapper">
                    <img src="../uploads/<?php echo $row['Gambar']; ?>" alt="Gambar Program">
                </div>

                <div class="content">
                    <h3><?= htmlspecialchars($row['NamaProgram']) ?></h3>

                    <div class="meta">
                        <div><i class='bx bx-calendar'></i> <?= htmlspecialchars($row['TarikhProgram']) ?></div>
                        <div><i class='bx bx-map'></i> <?= htmlspecialchars($row['Lokasi']) ?></div>
                    </div>

                    <div class="action-buttons">
                        <a class="btn view" href="program_detail.php?id=<?= $row['IDProgram'] ?>">
                            Lihat Butiran
                        </a>

                        <a class="btn delete" href="remove_saved.php?id=<?= $row['IDSimpan'] ?>" onclick="return confirm('Adakah anda pasti mahu membuang program ini?')">
                            <i class='bx bx-trash'></i> Buang
                        </a>
                    </div>
                </div>
            </div>

        <?php } ?>
        </div>
    <?php } else { ?>
        <div class="empty-state">
            <div class="empty-icon"><i class='bx bx-folder-open'></i></div>
            <p style="font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 6px;">Zon Simpanan Kosong</p>
            <p>Tiada program yang disimpan buat masa ini. Jom cari program menarik di halaman utama!</p>
        </div>
    <?php } ?>

</div>

</body>
</html>