<?php
session_start();

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Penganjur") {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';

$idPenganjur = $_SESSION['IDPengguna'];

/* ================== TAB VIEW SYSTEM ================== */
$view = isset($_GET['view']) ? $_GET['view'] : 'semua';

/* ================== NOTIFICATION ================== */
$notifData = $conn->query("
    SELECT * FROM notifikasi 
    WHERE IDPengguna='$idPenganjur'
    ORDER BY TarikhHantar DESC
");

$countNotif = $conn->query("
    SELECT COUNT(*) as total 
    FROM notifikasi 
    WHERE IDPengguna='$idPenganjur' 
    AND StatusBaca='Belum Baca'
")->fetch_assoc()['total'];

/* ================== ANALYTICS (HANYA DIKIRA JIKA VIEW == 'SEMUA') ================== */
if ($view == 'semua') {
    $totalProgram = $conn->query("
        SELECT COUNT(*) as total 
        FROM program 
        WHERE IDPenganjur='$idPenganjur' AND StatusProgram != 'Draft'
    ")->fetch_assoc()['total'];

    $activeProgram = $conn->query("
        SELECT COUNT(*) as total 
        FROM program 
        WHERE StatusProgram='Aktif' 
        AND IDPenganjur='$idPenganjur'
    ")->fetch_assoc()['total'];

    $pendingProgram = $conn->query("
        SELECT COUNT(*) as total 
        FROM program 
        WHERE StatusProgram='Menunggu'
        AND IDPenganjur='$idPenganjur'
    ")->fetch_assoc()['total'];

    $rejectedProgram = $conn->query("
        SELECT COUNT(*) as total 
        FROM program 
        WHERE StatusProgram='Ditolak'
        AND IDPenganjur='$idPenganjur'
    ")->fetch_assoc()['total'];

    $totalPendaftaranRow = $conn->query("
        SELECT COUNT(*) as total 
        FROM pendaftaran pd
        JOIN program p ON pd.IDProgram = p.IDProgram
        WHERE p.IDPenganjur='$idPenganjur'
    ")->fetch_assoc();
    $totalPendaftaran = isset($totalPendaftaranRow['total']) ? $totalPendaftaranRow['total'] : 0;

    $approvalRate = ($totalProgram > 0) 
        ? round(($activeProgram / $totalProgram) * 100)
        : 0;

    // ANALYTIC RATING
    $ratingQuery = $conn->query("
        SELECT AVG(pd.Rating) as purata, COUNT(pd.Rating) as jumlah_rating
        FROM pendaftaran pd
        JOIN program p ON pd.IDProgram = p.IDProgram
        WHERE p.IDPenganjur='$idPenganjur' AND pd.Rating IS NOT NULL
    ")->fetch_assoc();

    $avgRating = $ratingQuery['purata'] ? round($ratingQuery['purata'], 1) : 0;
    $totalRatingsCount = isset($ratingQuery['jumlah_rating']) ? $ratingQuery['jumlah_rating'] : 0;

    $programRatingsQuery = $conn->query("
        SELECT p.NamaProgram, AVG(pd.Rating) as purata_program
        FROM pendaftaran pd
        JOIN program p ON pd.IDProgram = p.IDProgram
        WHERE p.IDPenganjur='$idPenganjur' AND pd.Rating IS NOT NULL
        GROUP BY p.IDProgram
        ORDER BY purata_program DESC
    ");

    $progNames = [];
    $progRatings = [];
    if ($programRatingsQuery) {
        while($row = $programRatingsQuery->fetch_assoc()){
            $progNames[] = $row['NamaProgram'];
            $progRatings[] = round($row['purata_program'], 2);
        }
    }

    /* ================== CHART ================== */
    $trendQuery = $conn->query("
        SELECT MONTH(TarikhProgram) as bulan, COUNT(*) as total 
        FROM program 
        WHERE IDPenganjur='$idPenganjur' AND StatusProgram != 'Draft'
        GROUP BY MONTH(TarikhProgram)
    ");

    $bulan = [];
    $totalTrend = [];
    while($row = $trendQuery->fetch_assoc()){
        $bulan[] = "Bulan " . $row['bulan'];
        $totalTrend[] = $row['total'];
    }

    $statusQuery = $conn->query("
        SELECT StatusProgram, COUNT(*) as total 
        FROM program 
        WHERE IDPenganjur='$idPenganjur' 
        GROUP BY StatusProgram
    ");

    $statusLabel = [];
    $statusData = [];
    while($row = $statusQuery->fetch_assoc()){
        $statusLabel[] = $row['StatusProgram'];
        $statusData[] = $row['total'];
    }
}

/* ================== SEARCH + FILTER BY VIEW ================== */
$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "
    SELECT program.*, kategori_program.NamaKategori 
    FROM program 
    LEFT JOIN kategori_program 
    ON program.IDKategori = kategori_program.IDKategori 
    WHERE program.IDPenganjur='$idPenganjur'
";

if ($view == 'draft') {
    $sql .= " AND program.StatusProgram='Draft'";
} elseif ($view == 'berjaya') {
    $sql .= " AND program.StatusProgram='Aktif'";
} else {
    $sql .= " AND program.StatusProgram != 'Draft'";
}

if(!empty($search)){
    $sql .= " AND program.NamaProgram LIKE '%$search%'";
}

$sql .= " ORDER BY program.TarikhCipta DESC";
$program = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniHub | Dashboard Penganjur</title>
    
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* FONT LALUAN BIASA / SANS-SERIF KEMAS UNTUK ELEMEN LAIN */
        * { box-sizing: border-box; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif; }
        body { margin: 0; background: #f4f6f9; color: #333333; }
        
        /* HANYA TAJUK UTAMA SAHAJA MENGGUNAKAN TIMES NEW ROMAN JALUR SERIF */
        h2, h3, .brand { font-family: 'Times New Roman', Times, serif !important; }

        /* Navbar gaya Biru Gelap mengikut imej rujukan */
        .navbar { background: linear-gradient(180deg, #10224d 0%, #0d1b3e 100%); padding: 14px 40px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.08); }
        .brand { font-size: 24px; font-weight: 700; color: #ffffff; text-decoration: none; display: flex; align-items: center; gap: 8px; }
        .role-badge { font-family: 'Segoe UI', sans-serif !important; font-size: 13px; font-weight: 600; background: rgba(255, 255, 255, 0.15); color: #fbbf24; padding: 3px 10px; border-radius: 20px; border: 1px solid rgba(251, 191, 36, 0.4); margin-left: 4px; }
        .nav-right { display: flex; align-items: center; gap: 15px; position: relative; }
        
        .nav-link { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 14px; font-weight: 600; padding: 6px 12px; border-bottom: 2px solid transparent; transition: all 0.2s; }
        .nav-link:hover, .nav-link.active { color: #ffffff; border-bottom: 2px solid #ffffff; }
        
        /* Ikon Loceng & Kapsul Maklumat */
        .icon { cursor: pointer; font-size: 20px; background: rgba(255,255,255,0.1); width: 38px; height: 38px; display: flex; align-items: center; justify-content: center; border-radius: 50%; position: relative; color: #ffca28; }
        .notif-badge { position: absolute; top: -2px; right: -2px; background: #ef4444; color: white; font-size: 10px; font-weight: bold; padding: 2px 6px; border-radius: 8px; }
        
        .user-box { font-size: 13.5px; font-weight: 700; color: #ffffff; background: rgba(255,255,255,0.15); padding: 7px 16px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.3); display: flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.15); }
        .logout-btn { background: #ef4444; padding: 6px 14px; border-radius: 8px; color: #ffffff; text-decoration: none; font-size: 13px; font-weight: 600; transition: background 0.2s; }
        .logout-btn:hover { background: #dc2626; }
        
        /* Hero Banner Utama */
        .hero-banner { background: linear-gradient(135deg, #555d98 0%, #1e88e5 100%); color: white; padding: 40px; display: flex; justify-content: space-between; align-items: center; }
        .hero-banner h2 { font-size: 30px; font-weight: 700; margin: 0; display: flex; align-items: center; gap: 12px; }
        .hero-banner p { margin: 5px 0 0 0; font-size: 14px; opacity: 0.85; }

        .notif-box { display: none; position: absolute; right: 0; top: 50px; width: 340px; background: white; border-radius: 12px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; overflow: hidden; z-index: 1000; }
        .notif-header { padding: 12px 16px; font-weight: 700; background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 14px; color: #333; }
        .notif-item { padding: 12px 16px; font-size: 13px; color: #475569; border-bottom: 1px solid #f1f5f9; }

        .container { max-width: 1300px; margin: 0 auto; padding: 30px 20px; }
        h3 { font-size: 16px; font-weight: 700; color: #0044cc; margin: 0 0 14px 0; display: flex; align-items: center; gap: 6px; }
        
        .action-group { display: flex; gap: 12px; }
        .btn-create { background: #ffffff; color: #0066cc; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); transition: 0.2s; }
        .btn-create:hover { background: #f4f6f9; }
        
        /* Gaya Butang Eksport Mengikut Reka Bentuk Asal */
        .btn-export { background: #ffffff; color: #333333; padding: 10px 18px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); transition: 0.2s; }
        .btn-export:hover { background: #f4f6f9; }

        /* Grid Statistik & Kad Konten */
        .analytics { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 16px; margin: -25px 0 30px 0; position: relative; z-index: 10; padding: 0 20px; }
        .card-box { background: white; padding: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.03); display: flex; flex-direction: column; justify-content: space-between; }
        .card-title { color: #888888; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; }
        .card-value { font-size: 26px; font-weight: 700; color: #111111; }
        .card-icon { font-size: 16px; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 8px; margin-bottom: 8px; color: white; }
        
        .c1 .card-icon { background: #3b82f6; } 
        .c2 .card-icon { background: #eab308; } 
        .c3 .card-icon { background: #10b981; } 
        .c4 .card-icon { background: #ef4444; } 
        .c6 .card-icon { background: #8b5cf6; } 
        .c7 .card-icon { background: #ec4899; }

        .chart-container { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; margin-bottom: 24px; }
        @media (max-width: 900px) { .chart-container, .rating-analytics-section { grid-template-columns: 1fr !important; } }
        .chart-box { background: white; padding: 20px; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.02); }

        .search-box { background: white; padding: 10px; border-radius: 12px; margin-bottom: 20px; display: flex; gap: 10px; border: 1px solid #e2e8f0; }
        .search-box input { flex: 1; padding: 10px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 14px; outline: none; }
        .search-box button { background: #0066cc; color: white; border: none; padding: 0 20px; border-radius: 8px; font-weight: 600; cursor: pointer; }

        .table-box { background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); border: 1px solid #e2e8f0; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 12px; background: #f8fafc; color: #475569; font-size: 12px; font-weight: 700; text-transform: uppercase; border-bottom: 1px solid #e2e8f0; }
        td { padding: 14px 12px; border-bottom: 1px solid #f1f5f9; font-size: 14px; color: #333333; }
        
        .status-badge { padding: 4px 10px; border-radius: 6px; font-size: 11px; font-weight: 700; display: inline-block; }
        .status-aktif { background: #d1fae5; color: #065f46; }
        .status-menunggu { background: #fef3c7; color: #92400e; }
        .status-draft { background: #f1f5f9; color: #475569; }
        .status-ditolak { background: #fee2e2; color: #991b1b; }

        .btn { padding: 6px 12px; border-radius: 8px; text-decoration: none; font-size: 12px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px; }
        .edit { background: #eff6ff; color: #2563eb; }
        .delete { background: #fee2e2; color: #ef4444; margin-left: 4px; }
        .view-btn { background: #ecfdf5; color: #10b981; }
    </style>
</head>
<body>

<div class="navbar">
    <a href="dashboard.php?view=semua" class="brand"><i class='bx bxs-graduation'></i> UniHub <span class="role-badge">Penganjur</span></a>
    <div class="nav-right">
        <a href="dashboard.php?view=semua" class="nav-link <?php echo ($view=='semua')?'active':''; ?>">Laman Utama</a>
        <a href="dashboard.php?view=draft" class="nav-link <?php echo ($view=='draft')?'active':''; ?>">📂 Draf</a>
        <a href="dashboard.php?view=berjaya" class="nav-link <?php echo ($view=='berjaya')?'active':''; ?>">🏆 Program Berjaya</a>
        
        <div class="icon" onclick="toggleNotif()">
            <i class='bx bxs-bell'></i>
            <?php if($countNotif > 0){ ?><span class="notif-badge"><?php echo $countNotif; ?></span><?php } ?>
        </div>

        <div class="notif-box" id="notifBox">
            <div class="notif-header" style="display: flex; justify-content: space-between; align-items: center;">
                <span>Notifikasi</span>
                <?php if($countNotif > 0 || ($notifData && $notifData->num_rows > 0)){ ?>
                    <a href="clear_notif.php" style="font-size: 11px; color: #ef4444; text-decoration: none; font-weight: 600;">🗑️ Buang Semua</a>
                <?php } ?>
            </div>
            
            <?php if($notifData && $notifData->num_rows > 0){ 
                while($n = $notifData->fetch_assoc()){ 
                    if($n['StatusPapar'] == 'Sorok') continue; 
                    ?>
                    <a href="read_notif.php?id=<?php echo $n['IDNotifikasi']; ?>" class="notif-item-link">
                        <div class="notif-item" style="<?php echo ($n['StatusBaca']=='Belum Baca') ? 'background:#eef2ff; font-weight:bold; color:#1e3a8a;' : ''; ?>">
                            📢 <?php echo $n['Mesej']; ?>
                        </div>
                    </a>
            <?php }} else { ?>
                <div class="notif-item">Tiada notifikasi</div>
            <?php } ?>
        </div>

        <div class="user-box"><i class='bx bx-user'></i> <?php echo $_SESSION['nama']; ?></div>
        <a href="../logout.php" class="logout-btn">Log Keluar</a>
    </div>
</div>

<div class="hero-banner">
    <div>
        <h2><i class='bx bx-bar-chart-square'></i> Papan Analitik</h2>
        <p>Selamat kembali, <?php echo $_SESSION['nama']; ?> - Maklumat dan statistik masa nyata</p>
    </div>
    <div class="action-group">
        <a href="create_program.php" class="btn-create"><i class='bx bx-plus-circle'></i> Cipta Program</a>
        <a href="report.php" target="_blank" class="btn-export"><i class='bx bx-file'></i> Eksport Laporan</a>
    </div>
</div>

<div class="container">

    <?php if ($view == 'semua') { ?>
        <div class="analytics">
            <div class="card-box c1">
                <div>
                    <div class="card-icon"><i class='bx bx-list-ul'></i></div>
                    <div class="card-title">Jumlah Program</div>
                </div>
                <div class="card-value"><?php echo $totalProgram; ?></div>
            </div>
            <div class="card-box c3">
                <div>
                    <div class="card-icon"><i class='bx bx-check-circle'></i></div>
                    <div class="card-title">Diterima</div>
                </div>
                <div class="card-value"><?php echo $activeProgram; ?></div>
            </div>
            <div class="card-box c2">
                <div>
                    <div class="card-icon"><i class='bx bx-time-five'></i></div>
                    <div class="card-title">Belum Selesai</div>
                </div>
                <div class="card-value"><?php echo $pendingProgram; ?></div>
            </div>
            <div class="card-box c4">
                <div>
                    <div class="card-icon"><i class='bx bx-x-circle'></i></div>
                    <div class="card-title">Ditolak</div>
                </div>
                <div class="card-value"><?php echo $rejectedProgram; ?></div>
            </div>
            <div class="card-box c6">
                <div>
                    <div class="card-icon"><i class='bx bx-group'></i></div>
                    <div class="card-title">Pendaftaran Pelajar</div>
                </div>
                <div class="card-value"><?php echo $totalPendaftaran; ?></div>
            </div>
            <div class="card-box c7">
                <div>
                    <div class="card-icon"><i class='bx bx-trending-up'></i></div>
                    <div class="card-title">Kadar Kelulusan</div>
                </div>
                <div class="card-value"><?php echo $approvalRate; ?>%</div>
            </div>
        </div>

        <div class="chart-container">
            <div class="chart-box">
                <h3><i class='bx bx-trending-up'></i> Trend Tempahan</h3>
                <div style="height: 280px;"><canvas id="lineChart"></canvas></div>
            </div>
            <div class="chart-box">
                <h3><i class='bx bx-doughnut-chart'></i> Agihan Status</h3>
                <div style="height: 280px;"><canvas id="pieChart"></canvas></div>
            </div>
        </div>

        <div class="rating-analytics-section" style="display: grid; grid-template-columns: 2fr 1.2fr; gap: 20px; margin-bottom: 24px;">
            <div class="chart-box">
                <h3><i class='bx bx-bar-chart-alt-2'></i> Purata Penilaian Mengikut Program</h3>
                <div style="height: 280px; position: relative;">
                    <canvas id="ratingChart"></canvas>
                </div>
            </div>
            <div class="chart-box" style="display: flex; flex-direction: column;">
                <h3><i class='bx bx-trophy'></i> Kedudukan Program Terbaik</h3>
                <div style="flex: 1; display: flex; flex-direction: column; gap: 10px; overflow-y: auto; max-height: 280px;">
                    <?php
                    $topRated = [];
                    for($i = 0; $i < count($progNames); $i++) {
                        $topRated[] = [
                            'name' => $progNames[$i],
                            'rating' => $progRatings[$i]
                        ];
                    }
                    usort($topRated, function($a, $b) {
                        if ($b['rating'] == $a['rating']) return 0;
                        return ($b['rating'] > $a['rating']) ? 1 : -1;
                    });

                    if (count($topRated) > 0) {
                        $rank = 1;
                        foreach(array_slice($topRated, 0, 5) as $tr) {
                            $badgeColor = ($rank == 1) ? '#f59e0b' : (($rank == 2) ? '#94a3b8' : (($rank == 3) ? '#b45309' : '#64748b'));
                            echo "<div style='display:flex; justify-content:space-between; align-items:center; padding:10px; border-radius:8px; background:#f8fafc; border:1px solid #e2e8f0;'>";
                            echo "  <div style='display:flex; align-items:center; gap:8px; min-width: 0; flex: 1;'>";
                            echo "      <span style='background:".$badgeColor."; color:white; width:20px; height:20px; display:flex; align-items:center; justify-content:center; border-radius:50%; font-size:10px; font-weight:bold; flex-shrink:0;'>".$rank."</span>";
                            echo "      <strong style='font-size:12px; color:#333; text-overflow:ellipsis; overflow:hidden; white-space:nowrap;'>".htmlspecialchars($tr['name'])."</strong>";
                            echo "  </div>";
                            echo "  <span style='font-size:12px; font-weight:700; color:#0066cc; flex-shrink:0;'>".$tr['rating']." / 5</span>";
                            echo "</div>";
                            $rank++;
                        }
                    } else {
                        echo "<div style='text-align:center; color:#94a3b8; padding:20px; font-size:12px; margin:auto 0;'>Tiada data penilaian program</div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    <?php } ?>

    <form method="GET" class="search-box">
        <input type="hidden" name="view" value="<?php echo $view; ?>">
        <input type="text" name="search" placeholder="Cari tajuk program atau acara di sini..." value="<?php echo $search; ?>">
        <button type="submit">Cari</button>
    </form>

    <div class="table-box">
        <h3 style="color:#333;">
            <?php 
                if($view == 'draft') echo "📂 Senarai Draf Program";
                elseif($view == 'berjaya') echo "🏆 Senarai Program Berjaya";
                else echo "📋 Senarai Program Keseluruhan";
            ?>
        </h3>

        <table>
            <thead>
                <tr>
                    <th>Program</th>
                    <th>Kategori</th>
                    <th>Tarikh</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php if($program && $program->num_rows > 0) {
                    while($row = $program->fetch_assoc()) { ?>
                    <tr>
                        <td><strong><?php echo $row['NamaProgram']; ?></strong></td>
                        <td><span style="background:#f1f5f9; padding:4px 8px; border-radius:4px; font-size:12px; color:#475569;"><?php echo isset($row['NamaKategori']) ? $row['NamaKategori'] : 'Tiada'; ?></span></td>
                        <td><?php echo $row['TarikhProgram']; ?></td>
                        <td><?php echo $row['Lokasi']; ?></td>
                        <td>
                            <?php
                            if($row['StatusProgram']=="Menunggu") echo "<span class='status-badge status-menunggu'>Menunggu</span>";
                            elseif($row['StatusProgram']=="Aktif") echo "<span class='status-badge status-aktif'>Aktif</span>";
                            elseif($row['StatusProgram']=="Draft") echo "<span class='status-badge status-draft'>Draf</span>";
                            else echo "<span class='status-badge status-ditolak'>Ditolak</span>";
                            ?>
                        </td>
                        <td>
                            <?php if($view == 'berjaya') { ?>
                                <a href="view_feedback.php?id=<?php echo $row['IDProgram']; ?>" class="btn view-btn"><i class='bx bx-message-square-detail'></i> Maklum Balas</a>
                            <?php } else { ?>
                                <a href="edit_program.php?id=<?php echo $row['IDProgram']; ?>" class="btn edit"><i class='bx bx-edit-alt'></i> Edit</a>
                            <?php } ?>
                            <a href="delete_program.php?id=<?php echo $row['IDProgram']; ?>" class="btn delete" onclick="return confirm('Buang program ini?')"><i class='bx bx-trash'></i> Buang</a>
                        </td>
                    </tr>
                    <?php } 
                } else { ?>
                    <tr><td colspan="6" style="text-align:center; color:#64748b; padding: 20px 0;">Tiada rekod program dijumpai.</td></tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

<script>
/* CARTA UTAMAKAN FONT STANDARD ACARA */
Chart.defaults.font.family = "'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif";

function toggleNotif(){
    let box = document.getElementById("notifBox");
    box.style.display = (box.style.display==="block") ? "none" : "block";
}
document.addEventListener("click", function(e){
    if(!e.target.closest(".icon")){ document.getElementById("notifBox").style.display="none"; }
});

<?php if ($view == 'semua') { ?>
// Line Chart (Trend Tempahan)
new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($bulan); ?>,
        datasets: [{ 
            label: 'Jumlah Keseluruhan', 
            data: <?php echo json_encode($totalTrend); ?>, 
            borderColor: '#2563eb', 
            backgroundColor: 'rgba(37, 99, 235, 0.1)', 
            tension: 0.4, 
            fill: true, 
            borderWidth: 3,
            pointBackgroundColor: '#2563eb'
        }]
    },
    options: { 
        responsive: true, 
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { x: { grid: { display: false } }, y: { grid: { color: '#f1f5f9' } } }
    }
});

// Doughnut Chart (Agihan Status)
new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: <?php echo json_encode($statusLabel); ?>,
        datasets: [{ 
            data: <?php echo json_encode($statusData); ?>, 
            backgroundColor: ['#eab308', '#10b981', '#ef4444', '#3b82f6'],
            borderWidth: 2,
            borderColor: '#ffffff'
        }]
    },
    options: { 
        responsive: true, 
        maintainAspectRatio: false, 
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12, padding: 15 } } },
        cutout: '70%'
    }
});

// Bar Chart (Purata Penilaian)
new Chart(document.getElementById('ratingChart'), {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($progNames); ?>,
        datasets: [{
            data: <?php echo json_encode($progRatings); ?>,
            backgroundColor: '#3b82f6',
            borderRadius: 6,
            maxBarThickness: 30
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false } },
            y: { min: 0, max: 5, ticks: { stepSize: 1 }, grid: { color: '#f1f5f9' } }
        }
    }
});
<?php } ?>
</script>
</body>
</html>