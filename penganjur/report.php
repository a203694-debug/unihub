<?php
session_start();
include '../config/db.php';

// Atas faktor sekuriti, pastikan hanya yang login sahaja boleh akses laporan
if(!isset($_SESSION['IDPengguna'])) {
    header("Location: ../login.php");
    exit();
}

$idPenganjur = $_SESSION['IDPengguna'];
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniHub | Laporan Rasmi Program</title>

    <style>
        /* SELARASKAN FONT ASAS KEPADA SANS-SERIF KEMAS */
        * { box-sizing: border-box; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif; }
        body {
            color: #1e293b;
            background: #ffffff;
            padding: 40px;
            margin: 0;
            line-height: 1.5;
        }

        /* Rekaan Kepala Surat / Header Laporan */
        .report-header {
            border-bottom: 3px double #1e3a8a;
            padding-bottom: 20px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        /* TAJUK UTAMA MENGGUNAKAN TIMES NEW ROMAN UNTUK ELEMEN FORMAL */
        .report-title h1 {
            margin: 0;
            font-family: 'Times New Roman', Times, serif !important;
            font-size: 28px;
            color: #1e3a8a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .report-title p {
            margin: 5px 0 0 0;
            font-size: 13px;
            color: #64748b;
        }

        .report-meta {
            text-align: right;
            font-size: 12px;
            color: #475569;
        }

        /* Rekaan Jadual Yang Kemas & Padat */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 13px;
        }

        th {
            background-color: #f1f5f9;
            color: #1e3a8a;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            border-top: 1px solid #94a3b8;
            border-bottom: 2px solid #94a3b8;
            padding: 12px 10px;
            text-align: left;
        }

        td {
            padding: 12px 10px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
        }

        tr:nth-child(even) {
            background-color: #f8fafc; /* Efek zebra halus untuk mudahkan pembacaan */
        }

        /* Gaya Status Ringkas */
        .status-badge {
            font-weight: 600;
        }

        /* Ruangan Tandatangan */
        .signature-section {
            margin-top: 60px;
            display: flex;
            justify-content: flex-end;
        }
        .signature-box {
            text-align: center;
            width: 200px;
            border-top: 1px solid #475569;
            padding-top: 8px;
            font-size: 13px;
            color: #475569;
        }

        /* Rekaan Butang Cetak */
        .action-area {
            margin-top: 40px;
            text-align: center;
        }

        .print-btn {
            padding: 12px 24px;
            background: #1e3a8a;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 6px -1px rgba(30, 58, 138, 0.2);
            transition: background 0.2s;
        }

        .print-btn:hover {
            background: #1d4ed8;
        }

        /* Trik Cetakan PDF */
        @media print {
            body {
                padding: 20px;
            }
            .action-area {
                display: none !important; /* Butang hilang terus dalam PDF */
            }
        }
    </style>
</head>

<body>

<div class="report-header">
    <div class="report-title">
        <h1>Laporan Ringkasan Program</h1>
        <p>Sistem Pengurusan Aktiviti Pelajar UniHub</p>
    </div>
    <div class="report-meta">
        <strong>Tarikh Cetakan:</strong> <?php echo date('d-m-Y'); ?><br>
        <strong>Dicetak Oleh:</strong> <?php echo htmlspecialchars(isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Penganjur'); ?>
    </div>
</div>

<table>
    <thead>
        <tr>
            <th style="width: 40%;">Nama Program</th>
            <th style="width: 20%;">Tarikh</th>
            <th style="width: 25%;">Lokasi</th>
            <th style="width: 15%;">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        // Mengambil program milik penganjur aktif sahaja untuk laporan peribadi yang tepat
        $result = $conn->query("SELECT * FROM program WHERE IDPenganjur='$idPenganjur' ORDER BY TarikhProgram DESC");

        if($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
            ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($row['NamaProgram']); ?></strong></td>
                <td><?php echo date('d/m/Y', strtotime($row['TarikhProgram'])); ?></td>
                <td><?php echo htmlspecialchars($row['Lokasi']); ?></td>
                <td class="status-badge">
                    <?php 
                    $status = $row['StatusProgram'];
                    if($status == 'Aktif') echo "<span style='color: #16a34a;'>Aktif / Berjaya</span>";
                    elseif($status == 'Menunggu') echo "<span style='color: #d97706;'>Menunggu Semakan</span>";
                    elseif($status == 'Draft') echo "<span style='color: #475569;'>Draf</span>";
                    else echo "<span style='color: #dc2626;'>Ditolak</span>";
                    ?>
                </td>
            </tr>
            <?php 
            }
        } else {
            echo "<tr><td colspan='4' style='text-align:center; color:#64748b;'>Tiada rekod program dijumpai.</td></tr>";
        } 
        ?>
    </tbody>
</table>

<div class="signature-section">
    <div class="signature-box">
        Disediakan Oleh Penganjur
    </div>
</div>

<div class="action-area">
    <button class="print-btn" onclick="window.print()">🖨️ Cetak / Simpan Ke PDF</button>
</div>

</body>
</html>