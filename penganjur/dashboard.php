<?php
session_start();

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Penganjur") {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';

$idPenganjur = $_SESSION['IDPengguna'];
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

/* ================== ANALYTICS ================== */

$totalProgram = $conn->query("
    SELECT COUNT(*) as total 
    FROM program 
    WHERE IDPenganjur='$idPenganjur'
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

$clicks = $conn->query("
    SELECT SUM(a.JumlahKlik) as total 
    FROM analitik a 
    JOIN program p ON a.IDProgram = p.IDProgram 
    WHERE p.IDPenganjur='$idPenganjur'
")->fetch_assoc()['total'] ?? 0;

$approvalRate = ($totalProgram > 0) 
    ? round(($activeProgram / $totalProgram) * 100)
    : 0;

/* ================== CHART ================== */

$trendQuery = $conn->query("
    SELECT MONTH(TarikhProgram) as bulan, COUNT(*) as total 
    FROM program 
    WHERE IDPenganjur='$idPenganjur' 
    GROUP BY MONTH(TarikhProgram)
");

$bulan = [];
$totalTrend = [];

while($row = $trendQuery->fetch_assoc()){
    $bulan[] = "Month " . $row['bulan'];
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

/* ================== SEARCH + JOIN ================== */

$search = isset($_GET['search']) ? $_GET['search'] : '';

$sql = "
    SELECT program.*, kategori_program.NamaKategori 
    FROM program 
    LEFT JOIN kategori_program 
    ON program.IDKategori = kategori_program.IDKategori 
    WHERE program.IDPenganjur='$idPenganjur'
";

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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            margin: 0;
            background: #f8fafc;
            color: #1e293b;
        }

        /* PREMIUM NAVBAR GRADIENT (DESIGN BARU) */
        .navbar {
            background: linear-gradient(90deg, #1e3a8a, #2563eb);
            color: white;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(30, 58, 138, 0.15);
        }

        .brand {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: white;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
            position: relative;
        }

        .icon {
            cursor: pointer;
            font-size: 18px;
            background: rgba(255, 255, 255, 0.15);
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s ease;
            position: relative;
        }

        .icon:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.05);
        }

        .notif-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #ef4444;
            color: white;
            font-size: 11px;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 10px;
            border: 2px solid #2563eb;
        }

        .user-box {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 500;
        }

        .logout-btn {
            background: #ef4444;
            padding: 8px 16px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .logout-btn:hover {
            background: #dc2626;
            transform: translateY(-1px);
        }

        /* NOTIFICATION BOX MODERN */
        .notif-box {
            display: none;
            position: absolute;
            right: 0;
            top: 55px;
            width: 320px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15);
            border: 1px solid #e2e8f0;
            overflow: hidden;
            z-index: 1000;
            animation: fadeIn 0.2s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .notif-header {
            padding: 16px;
            font-weight: 600;
            background: #f8fafc;
            border-bottom: 1px solid #edf2f7;
            color: #0f172a;
            font-size: 14px;
        }

        .notif-item-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .notif-item {
            padding: 14px 16px;
            font-size: 13px;
            color: #475569;
            border-bottom: 1px solid #f1f5f9;
            transition: background 0.2s;
            line-height: 1.5;
        }

        .notif-item:hover {
            background: #f1f5f9;
        }

        /* CONTAINER GENERAL */
        .container {
            max-width: 1300px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        h2, h3 {
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.5px;
            margin: 0;
        }

        h2 { font-size: 26px; }
        h3 { font-size: 18px; margin-bottom: 16px;}

        /* ACTION BUTTONS TOP (DESIGN BARU) */
        .action-group {
            display: flex;
            gap: 12px;
        }

        .btn-create {
            background: #22c55e;
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2);
        }

        .btn-create:hover {
            background: #16a34a;
            transform: translateY(-1px);
        }

        .btn-export {
            background: #1e3a8a;
            color: white;
            padding: 12px 20px;
            border-radius: 12px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
        }

        .btn-export:hover {
            background: #1d4ed8;
            transform: translateY(-1px);
        }

        /* ANALYTICS GRID SYSTEM (DESIGN BARU) */
        .analytics {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 20px;
            margin: 32px 0;
        }

        .card-box {
            background: white;
            padding: 24px;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .card-box:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
        }

        .card-title {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-value {
            font-size: 30px;
            font-weight: 700;
            color: #0f172a;
            margin-top: 12px;
        }

        .card-icon {
            font-size: 20px;
            background: #f1f5f9;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }

        /* Borders left custom dynamic accents */
        .c1 { border-top: 4px solid #6366f1; }
        .c2 { border-top: 4px solid #22c55e; }
        .c3 { border-top: 4px solid #f59e0b; }
        .c4 { border-top: 4px solid #ef4444; }
        .c5 { border-top: 4px solid #3b82f6; }
        .c6 { border-top: 4px solid #8b5cf6; }

        /* CHARTS CONTAINER (DESIGN BARU) */
        .chart-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        @media (max-width: 900px) {
            .chart-container { grid-template-columns: 1fr; }
        }

        .chart-box {
            background: white;
            padding: 24px;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
        }

        /* SEARCH BAR (DESIGN BARU) */
        .search-box {
            background: white;
            padding: 16px;
            border-radius: 16px;
            margin-bottom: 24px;
            display: flex;
            gap: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
        }

        .search-box input {
            flex: 1;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-box input:focus {
            border-color: #2563eb;
        }

        .search-box button {
            background: #1e3a8a;
            color: white;
            border: none;
            padding: 0 24px;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .search-box button:hover {
            background: #1d4ed8;
        }

        /* 🔒 JADUAL SENARAI PROGRAM (KEKALKAN DESIGN ASAL KAU SEBIJI) */
        .table-box {
            margin-top: 20px;
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px;
            background: #f9fafb;
            color: #6b7280;
        }

        td {
            padding: 12px;
            border-top: 1px solid #eee;
        }

        tr:hover {
            background: #f9fafb;
        }

        /* BUTANG AKSI PETAK ASAL */
        .btn {
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
            display: inline-block;
        }

        .edit { background: #3b82f6; color: white; }
        .delete { background: #ef4444; color: white; }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="brand">🎓 UniHub</div>

    <div class="nav-right">
        <!-- Notification Trigger -->
        <div class="icon" onclick="toggleNotif()">
            🔔
            <?php if($countNotif > 0){ ?>
                <span class="notif-badge"><?php echo $countNotif; ?></span>
            <?php } ?>
        </div>

        <!-- Notification Box -->
        <div class="notif-box" id="notifBox">
            <div class="notif-header">Notifications</div>

            <?php if($notifData && $notifData->num_rows > 0){ 
                while($n = $notifData->fetch_assoc()){ ?>
                
                <a href="read_notif.php?id=<?php echo $n['IDNotifikasi']; ?>" class="notif-item-link">
                    <div class="notif-item" style="<?php echo ($n['StatusBaca']=='Belum Baca') ? 'background:#eef2ff; font-weight:bold; color:#1e3a8a;' : ''; ?>">
                        📢 <?php echo $n['Mesej']; ?>
                    </div>
                </a>

            <?php }} else { ?>
                <div class="notif-item">Tiada notifikasi</div>
            <?php } ?>
        </div>

        <div class="user-box">
            👤 <?php echo $_SESSION['nama']; ?>
        </div>

        <a href="../logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">

    <!-- HEADER ACTION SECTION -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:28px;">
        <h2>📊 Dashboard Penganjur</h2>

        <div class="action-group">
            <a href="create_program.php" class="btn-create">
                ➕ Cipta Program
            </a>

            <button onclick="window.open('report.php','_blank')" class="btn-export">
                📤 Export Report
            </button>
        </div>
    </div>

    <!-- ANALYTICS CARDS (DESIGN BARU) -->
    <div class="analytics">

        <div class="card-box c1">
            <div class="card-title">Total Program <span class="card-icon">📌</span></div>
            <div class="card-value"><?php echo $totalProgram; ?></div>
        </div>

        <div class="card-box c2">
            <div class="card-title">Approved <span class="card-icon">✅</span></div>
            <div class="card-value"><?php echo $activeProgram; ?></div>
        </div>

        <div class="card-box c3">
            <div class="card-title">Pending <span class="card-icon">⏳</span></div>
            <div class="card-value"><?php echo $pendingProgram; ?></div>
        </div>

        <div class="card-box c4">
            <div class="card-title">Rejected <span class="card-icon">❌</span></div>
            <div class="card-value"><?php echo $rejectedProgram; ?></div>
        </div>

        <div class="card-box c5">
            <div class="card-title">Total Clicks <span class="card-icon">👀</span></div>
            <div class="card-value"><?php echo $clicks; ?></div>
        </div>

        <div class="card-box c6">
            <div class="card-title">Approval Rate <span class="card-icon">📈</span></div>
            <div class="card-value"><?php echo $approvalRate; ?>%</div>
        </div>

    </div>

    <!-- CHART GRAPH SYSTEMS -->
    <div class="chart-container">
        <div class="chart-box">
            <canvas id="lineChart" style="max-height: 320px;"></canvas>
        </div>

        <div class="chart-box">
            <canvas id="pieChart" style="max-height: 320px;"></canvas>
        </div>
    </div>

    <!-- SEARCH FILTER BAR -->
    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="Cari tajuk program atau acara di sini..." value="<?php echo $search; ?>">
        <button type="submit">Search</button>
    </form>

    <!-- 🔒 JADUAL SENARAI PROGRAM (SEBIJI VERSI ASAL KAU) -->
    <div class="table-box">
        <h3>Senarai Program</h3>

        <table>
            <tr>
                <th>Program</th>
                <th>Kategori</th>
                <th>Tarikh</th>
                <th>Lokasi</th>
                <th>Status</th>
                <th>Tindakan</th>
            </tr>

            <?php while($row = $program->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['NamaProgram']; ?></td>
                <td><?php echo $row['NamaKategori'] ?? 'Tiada'; ?></td>
                <td><?php echo $row['TarikhProgram']; ?></td>
                <td><?php echo $row['Lokasi']; ?></td>
                <td>
                    <?php
                    if($row['StatusProgram']=="Menunggu"){
                        echo "<span style='color:orange;'>Menunggu</span>";
                    } elseif($row['StatusProgram']=="Aktif"){
                        echo "<span style='color:green;'>Aktif</span>";
                    } else {
                        echo "<span style='color:red;'>Ditolak</span>";
                    }
                    ?>
                </td>
                <td>
                    <a href="edit_program.php?id=<?php echo $row['IDProgram']; ?>" class="btn edit">Edit</a>
                    <a href="delete_program.php?id=<?php echo $row['IDProgram']; ?>" class="btn delete"
                       onclick="return confirm('Delete this program?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<script>
function toggleNotif(){
    let box = document.getElementById("notifBox");
    box.style.display = (box.style.display==="block") ? "none" : "block";
}

document.addEventListener("click", function(e){
    if(!e.target.closest(".icon")){
        document.getElementById("notifBox").style.display="none";
    }
});

// Chart.js - Line Graph Configuration
new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: <?php echo json_encode($bulan); ?>,
        datasets: [{
            label: 'Trend Program Ciptaan',
            data: <?php echo json_encode($totalTrend); ?>,
            borderColor: '#4f46e5',
            backgroundColor: 'rgba(79, 70, 229, 0.1)',
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});

// Chart.js - Pie Graph Configuration
new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
        labels: <?php echo json_encode($statusLabel); ?>,
        datasets: [{
            data: <?php echo json_encode($statusData); ?>,
            backgroundColor: ['#f59e0b', '#22c55e', '#ef4444', '#6366f1']
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

</body>
</html>