<?php
session_start();
include '../config/db.php';

// SEMAK LOGIN
if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Penganjur") {
    header("Location: ../login.php");
    exit();
}

$idProgram = isset($_GET['id']) ? $_GET['id'] : '';

// AMBIL MAKLUMAT PROGRAM
$programQuery = $conn->query("SELECT NamaProgram FROM program WHERE IDProgram='$idProgram' AND IDPenganjur='{$_SESSION['IDPengguna']}'");
$programInfo = $programQuery->fetch_assoc();

if(!$programInfo) {
    echo "❌ Program tidak ditemui atau anda tiada akses.";
    exit();
}

// AMBIL SENARAI FEEDBACK & STUDENT
$feedbackQuery = $conn->query("
    SELECT pd.StatusKehadiran, pd.Feedback, pd.Rating, u.nama 
    FROM pendaftaran pd
    JOIN pengguna u ON pd.IDPengguna = u.IDPengguna
    WHERE pd.IDProgram = '$idProgram'
");
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Maklum Balas Pelajar | UniHub</title>
    <style>
        /* FONT SANS-SERIF KEMAS UNTUK ELEMEN BIASA */
        * { box-sizing: border-box; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif; }
        body { background: #f4f6f9; margin: 0; padding: 40px; color: #333333; }
        
        .box { max-width: 1000px; margin: auto; background: white; padding: 35px; border-radius: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid #e2e8f0; }
        
        /* HANYA TAJUK UTAMA MENGGUNAKAN TIMES NEW ROMAN JALUR SERIF */
        h2 { margin: 0 0 5px 0; color: #10224d; font-family: 'Times New Roman', Times, serif !important; font-size: 28px; font-weight: 700; }
        
        p.subtitle { color: #64748b; font-size: 14px; margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        
        th { text-align: left; padding: 12px; background: #f8fafc; color: #475569; font-size: 12px; font-weight: 700; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; }
        td { padding: 14px 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #333333; vertical-align: top; }
        
        .badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; display: inline-block; }
        .hadir { background: #d1fae5; color: #065f46; }
        .tidak-hadir { background: #fee2e2; color: #991b1b; }
        
        .feedback-text { background: #fafafa; padding: 12px; border-radius: 8px; border-left: 4px solid #cbd5e1; font-style: italic; color: #475569; line-height: 1.5; }
        .tiada-feedback { color: #94a3b8; font-style: italic; font-size: 13px; }
        
        .btn-back { display: inline-block; padding: 10px 18px; background: #ffffff; color: #333333; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 13px; margin-bottom: 20px; border: 1px solid #cbd5e1; transition: background 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .btn-back:hover { background: #f4f6f9; }
    </style>
</head>
<body>

<div class="box">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
        <a href="dashboard.php?view=berjaya" class="btn-back" style="margin-bottom:0;">⬅ Kembali ke Dashboard</a>
        <a href="export_program_report.php?id=<?php echo $idProgram; ?>" target="_blank" style="display:inline-block; padding:10px 18px; background:#10b981; color:white; text-decoration:none; border-radius:8px; font-weight:600; font-size:13px; transition:background 0.2s;"><i class='bx bx-file'></i> Eksport Laporan (PDF/Cetak)</a>
    </div>
    
    <h2>⭐ Rekod Maklum Balas Pelajar</h2>
    <p class="subtitle">Program: <strong><?php echo htmlspecialchars($programInfo['NamaProgram']); ?></strong></p>

    <table>
        <thead>
            <tr>
                <th style="width: 25%;">Nama Pelajar</th>
                <th style="width: 15%;">Kehadiran</th>
                <th style="width: 20%;">Penilaian</th>
                <th style="width: 40%;">Maklum Balas Diberikan</th>
            </tr>
        </thead>
        <tbody>
            <?php if($feedbackQuery && $feedbackQuery->num_rows > 0) {
                while($f = $feedbackQuery->fetch_assoc()) { ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($f['nama']); ?></strong></td>
                    <td>
                        <?php if($f['StatusKehadiran'] == 'Hadir') { ?>
                            <span class="badge hadir">Hadir</span>
                        <?php } else { ?>
                            <span class="badge tidak-hadir">Tidak Hadir</span>
                        <?php } ?>
                    </td>
                    <td>
                        <?php 
                        if($f['StatusKehadiran'] == 'Hadir' && !empty($f['Rating'])) {
                            $stars = '';
                            for($s = 1; $s <= 5; $s++) {
                                if($s <= $f['Rating']) $stars .= '⭐';
                                else $stars .= '<span style="filter: grayscale(100%); opacity: 0.3;">⭐</span>';
                            }
                            echo $stars . " <span style='font-size:12px; font-weight:bold; color:#475569;'>(" . $f['Rating'] . "/5)</span>";
                        } else {
                            echo "<span style='color:#94a3b8; font-style:italic;'>-</span>";
                        }
                        ?>
                    </td>
                    <td>
                        <?php if(!empty($f['Feedback'])) { ?>
                            <div class="feedback-text">"<?php echo htmlspecialchars($f['Feedback']); ?>"</div>
                        <?php } else { ?>
                            <span class="tiada-feedback">Belum menulis maklum balas atau tidak hadir.</span>
                        <?php } ?>
                    </td>
                </tr>
                <?php } 
            } else { ?>
                <tr>
                    <td colspan="4" style="text-align: center; color: #94a3b8; padding: 30px;">Belum ada sebarang pendaftaran untuk program ini.</td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>