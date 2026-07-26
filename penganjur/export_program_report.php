<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Penganjur") {
    header("Location: ../login.php");
    exit();
}

$idPenganjur = $_SESSION['IDPengguna'];
$idProgram = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

// Query program info
$programQuery = $conn->query("
    SELECT p.*, k.NamaKategori, u.nama as NamaPenganjur
    FROM program p
    LEFT JOIN kategori_program k ON p.IDKategori = k.IDKategori
    JOIN pengguna u ON p.IDPenganjur = u.IDPengguna
    WHERE p.IDProgram = '$idProgram' AND p.IDPenganjur = '$idPenganjur'
");
$program = $programQuery ? $programQuery->fetch_assoc() : null;

if(!$program) {
    die("<div style='font-family:sans-serif; text-align:center; padding:50px;'>❌ Program tidak ditemui atau anda tiada kebenaran untuk mengakses laporan ini.</div>");
}

// Query registered students & feedback
$studentsQuery = $conn->query("
    SELECT pd.*, u.nama, u.emel
    FROM pendaftaran pd
    JOIN pengguna u ON pd.IDPengguna = u.IDPengguna
    WHERE pd.IDProgram = '$idProgram'
    ORDER BY pd.TarikhDaftar ASC
");

// Calculate stats
$totalRegistered = $studentsQuery ? $studentsQuery->num_rows : 0;
$totalHadir = 0;
$totalTidakHadir = 0;
$totalRatingSum = 0;
$ratingCount = 0;

$studentsList = [];
if($studentsQuery) {
    while($row = $studentsQuery->fetch_assoc()){
        $studentsList[] = $row;
        if($row['StatusKehadiran'] == 'Hadir') $totalHadir++;
        elseif($row['StatusKehadiran'] == 'Tidak Hadir') $totalTidakHadir++;
        
        if(!empty($row['Rating'])) {
            $totalRatingSum += $row['Rating'];
            $ratingCount++;
        }
    }
}

$avgRating = $ratingCount > 0 ? round($totalRatingSum / $ratingCount, 1) : '-';
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Program - <?php echo htmlspecialchars($program['NamaProgram']); ?> | UniHub</title>
    
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        * { box-sizing: border-box; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif; }
        body {
            color: #1e293b;
            background: #f8fafc;
            padding: 30px 20px;
            margin: 0;
        }

        .report-card {
            max-width: 950px;
            margin: 0 auto;
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        /* HEADER & KEPALA SURAT */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #1e3a8a;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        .brand-title {
            font-family: 'Times New Roman', Times, serif !important;
            font-size: 28px;
            font-weight: 700;
            color: #10224d;
        }

        .report-subtitle {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        .btn-print {
            background: #1e3a8a;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: 0.2s;
        }
        .btn-print:hover { background: #1d4ed8; }

        .btn-close {
            background: #f1f5f9;
            color: #475569;
            padding: 10px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: 1px solid #cbd5e1;
        }

        /* RINGKASAN PROGRAM */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            margin-bottom: 30px;
            font-size: 13.5px;
        }

        .info-item label {
            font-weight: 700;
            color: #64748b;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: block;
            margin-bottom: 4px;
        }

        .info-item span {
            color: #0f172a;
            font-weight: 600;
        }

        /* STATISTIK RINGKAS */
        .stats-bar {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-bottom: 30px;
        }

        .stat-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 16px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-box .title { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; }
        .stat-box .val { font-size: 22px; font-weight: 700; color: #10224d; margin-top: 4px; }

        /* JADUAL */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th {
            background: #10224d;
            color: #ffffff;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 12px 10px;
            text-align: left;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            vertical-align: top;
        }

        tr:nth-child(even) { background-color: #f8fafc; }

        .badge {
            padding: 3px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            display: inline-block;
        }
        .hadir { background: #d1fae5; color: #065f46; }
        .tidak-hadir { background: #fee2e2; color: #991b1b; }
        .belum-isi { background: #fef3c7; color: #92400e; }

        /* TANDATANGAN & FOOTER */
        .footer-sign {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding-top: 20px;
            border-top: 1px solid #e2e8f0;
            font-size: 12px;
            color: #64748b;
        }

        .sign-box {
            text-align: center;
        }
        .sign-line {
            width: 180px;
            border-bottom: 1px solid #000;
            margin-bottom: 6px;
            margin-top: 50px;
        }

        @media print {
            body { background: white; padding: 0; }
            .report-card { border: none; box-shadow: none; padding: 0; max-width: 100%; }
            .header-actions { display: none; }
        }
    </style>
</head>
<body>

<div class="report-card">
    <div class="header">
        <div>
            <div class="brand-title">🎓 UniHub | Laporan Rasmi Program</div>
            <div class="report-subtitle">Senarai Pendaftaran, Pengesahan Kehadiran & Maklum Balas Pelajar</div>
        </div>
        <div class="header-actions">
            <button onclick="window.print()" class="btn-print"><i class='bx bx-printer'></i> Cetak / Simpan PDF</button>
            <a href="dashboard.php?view=berjaya" class="btn-close">Tutup</a>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-item">
            <label>Nama Program</label>
            <span><?php echo htmlspecialchars($program['NamaProgram']); ?></span>
        </div>
        <div class="info-item">
            <label>Penganjur</label>
            <span><?php echo htmlspecialchars($program['NamaPenganjur']); ?></span>
        </div>
        <div class="info-item">
            <label>Tarikh & Masa</label>
            <span><?php echo date('d/m/Y', strtotime($program['TarikhProgram'])); ?> (<?php echo date('h:i A', strtotime($program['MasaProgram'])); ?>)</span>
        </div>
        <div class="info-item">
            <label>Lokasi / Tempat</label>
            <span><?php echo htmlspecialchars($program['Lokasi']); ?></span>
        </div>
        <div class="info-item">
            <label>Kategori</label>
            <span><?php echo htmlspecialchars($program['NamaKategori'] ? $program['NamaKategori'] : 'Umum'); ?></span>
        </div>
        <div class="info-item">
            <label>Tarikh Laporan Dijana</label>
            <span><?php echo date('d/m/Y h:i A'); ?></span>
        </div>
    </div>

    <div class="stats-bar">
        <div class="stat-box">
            <div class="title">Jumlah Pendaftar</div>
            <div class="val"><?php echo $totalRegistered; ?></div>
        </div>
        <div class="stat-box">
            <div class="title">Jumlah Hadir</div>
            <div class="val" style="color:#10b981;"><?php echo $totalHadir; ?></div>
        </div>
        <div class="stat-box">
            <div class="title">Tidak Hadir</div>
            <div class="val" style="color:#ef4444;"><?php echo $totalTidakHadir; ?></div>
        </div>
        <div class="stat-box">
            <div class="title">Purata Rating</div>
            <div class="val" style="color:#f59e0b;"><?php echo $avgRating; ?> <?php echo is_numeric($avgRating) ? '⭐' : ''; ?></div>
        </div>
    </div>

    <h3 style="font-size: 16px; color: #10224d; margin-bottom: 12px;">📋 Senarai Pendaftaran & Maklum Balas Pelajar</h3>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">Bil</th>
                <th style="width: 25%;">Nama Pelajar</th>
                <th style="width: 20%;">Emel</th>
                <th style="width: 12%;">Kehadiran</th>
                <th style="width: 10%;">Rating</th>
                <th style="width: 28%;">Maklum Balas / Sebab</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($studentsList) > 0) {
                $bil = 1;
                foreach($studentsList as $s) { ?>
                <tr>
                    <td><?php echo $bil++; ?></td>
                    <td><strong><?php echo htmlspecialchars($s['nama']); ?></strong></td>
                    <td><?php echo htmlspecialchars($s['emel']); ?></td>
                    <td>
                        <?php 
                        if($s['StatusKehadiran'] == 'Hadir') echo "<span class='badge hadir'>Hadir</span>";
                        elseif($s['StatusKehadiran'] == 'Tidak Hadir') echo "<span class='badge tidak-hadir'>Tidak Hadir</span>";
                        else echo "<span class='badge belum-isi'>Belum Isi</span>";
                        ?>
                    </td>
                    <td>
                        <?php echo !empty($s['Rating']) ? $s['Rating'] . "/5 ⭐" : "-"; ?>
                    </td>
                    <td>
                        <?php 
                        if(!empty($s['Feedback'])) {
                            echo "<i>\"" . htmlspecialchars($s['Feedback']) . "\"</i>";
                        } else {
                            echo "<span style='color:#94a3b8; font-style:italic;'>Tiada</span>";
                        }
                        ?>
                    </td>
                </tr>
                <?php }
            } else { ?>
                <tr>
                    <td colspan="6" style="text-align: center; color: #94a3b8; padding: 25px;">Tiada pendaftaran bagi program ini.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div class="footer-sign">
        <div>UniHub Sistem Pengurusan Aktiviti Pelajar &copy; <?php echo date('Y'); ?></div>
        <div class="sign-box">
            <div class="sign-line"></div>
            <div><strong><?php echo htmlspecialchars($program['NamaPenganjur']); ?></strong></div>
            <div>Penganjur Program</div>
        </div>
    </div>
</div>

</body>
</html>
