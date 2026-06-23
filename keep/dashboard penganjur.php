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
<html>
<head>
    <title>UniHub | Dashboard Penganjur</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            background: #f1f5f9;
        }

        /* NAVBAR */
        .navbar {
            background: white;
            padding: 14px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        }

        .brand {
            font-weight: bold;
            font-size: 18px;
            color: #4f46e5;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
        }

        .icon {
            font-size: 18px;
            cursor: pointer;
            padding: 8px;
            border-radius: 8px;
        }

        .icon:hover {
            background: #f1f5f9;
        }

        .user-box {
            background: #4f46e5;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
        }

        /* NOTIFICATION */
        .notif-box {
            display: none;
            position: absolute;
            right: 0;
            top: 45px;
            width: 260px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .notif-header {
            padding: 10px;
            font-weight: bold;
            border-bottom: 1px solid #eee;
        }

        .notif-item {
            padding: 10px;
            font-size: 13px;
            border-bottom: 1px solid #f1f1f1;
        }

        /* CONTAINER */
        .container {
            padding: 30px;
        }

        .analytics{
    display:grid;
    grid-template-columns:repeat(6,1fr);
    gap:18px;
    margin-bottom:25px;
}

.card-box{
    background:white;
    padding:22px;
    border-radius:18px;
    box-shadow:0 8px 20px rgba(0,0,0,0.06);
    transition:0.3s;
    border-left:5px solid;
}

.card-box:hover{
    transform:translateY(-5px);
}

.card-title{
    color:#64748b;
    font-size:13px;
    margin-bottom:10px;
}

.card-value{
    font-size:28px;
    font-weight:bold;
    color:#0f172a;
}

.card-icon{
    font-size:24px;
    float:right;
}

.c1{border-color:#6366f1;}
.c2{border-color:#22c55e;}
.c3{border-color:#f59e0b;}
.c4{border-color:#ef4444;}
.c5{border-color:#3b82f6;}
.c6{border-color:#8b5cf6;}

        /* CHART */
        .chart-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-top: 25px;
        }

        .chart-box {
            background: white;
            padding: 20px;
            border-radius: 12px;
        }

        /* SEARCH */
        .search-box {
            background: white;
            padding: 15px;
            border-radius: 12px;
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }

        .search-box input {
            flex: 1;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .search-box button {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 8px;
        }

        /* TABLE */
        .table-box {
            margin-top: 20px;
            background: white;
            border-radius: 12px;
            padding: 20px;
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

        /* BUTTON */
        .btn {
            padding: 6px 10px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 12px;
        }

        .edit {background:#3b82f6;color:white;}
        .delete {background:#ef4444;color:white;}
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <div class="brand">🎓 UniHub</div>

    <div class="nav-right">
        <div class="icon" onclick="toggleNotif()">
    🔔
    <?php if($countNotif > 0){ ?>
        <span style="color:red; font-size:12px;">
            (<?php echo $countNotif; ?>)
        </span>
    <?php } ?>
</div>

        <div class="notif-box" id="notifBox">
    <div class="notif-header">Notifications</div>

    <?php if($notifData && $notifData->num_rows > 0){ 
        while($n = $notifData->fetch_assoc()){ ?>
        
        <a href="read_notif.php?id=<?php echo $n['IDNotifikasi']; ?>" style="text-decoration:none; color:black;">
            <div style="
                padding:10px;
                border-bottom:1px solid #eee;
                <?php echo ($n['StatusBaca']=='Belum Baca') ? 'background:#eef2ff; font-weight:bold;' : ''; ?>
            ">
                <?php echo $n['Mesej']; ?>
            </div>
        </a>

    <?php }} else { ?>
        <div style="padding:10px;">Tiada notifikasi</div>
    <?php } ?>
</div>

        <div class="user-box">
            <?php echo $_SESSION['nama']; ?>
        </div>

        <a href="../logout.php">Logout</a>
    </div>
</div>

<div class="container">

    <!-- HEADER -->
    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
        <h2>📊 Dashboard</h2>

        <div>
            <a href="create_program.php"
               style="background:#22c55e;color:white;padding:10px 15px;border-radius:8px;text-decoration:none;">
                + Cipta Program
            </a>

            <button onclick="window.open('report.php','_blank')"
                    style="background:#4f46e5;color:white;padding:10px 15px;border-radius:8px;border:none;">
                Export
            </button>
        </div>
    </div>

    <!-- ANALYTICS -->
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

    <!-- CHART -->
    <div class="chart-container">
        <div class="chart-box">
            <canvas id="lineChart"></canvas>
        </div>

        <div class="chart-box">
            <canvas id="pieChart"></canvas>
        </div>
    </div>

    <!-- SEARCH -->
    <form method="GET" class="search-box">
        <input type="text" name="search" placeholder="🔍 Cari program..." value="<?php echo $search; ?>">
        <button>Search</button>
    </form>

    <!-- TABLE -->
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

new Chart(document.getElementById('lineChart'), {
    type:'line',
    data:{
        labels:<?php echo json_encode($bulan); ?>,
        datasets:[{data:<?php echo json_encode($totalTrend); ?>}]
    }
});

new Chart(document.getElementById('pieChart'), {
    type:'pie',
    data:{
        labels:<?php echo json_encode($statusLabel); ?>,
        datasets:[{data:<?php echo json_encode($statusData); ?>}]
    }
});
</script>

</body>
</html>