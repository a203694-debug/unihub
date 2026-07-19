<?php
session_start();

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Admin") {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';

$result = $conn->query("
SELECT program.*, pengguna.nama 
FROM program
JOIN pengguna ON program.IDPenganjur = pengguna.IDPengguna
WHERE program.StatusProgram='Menunggu'
");
$totalPending = $conn->query("SELECT COUNT(*) as total FROM program WHERE StatusProgram='Menunggu'")->fetch_assoc()['total'];
$totalProgram = $conn->query("SELECT COUNT(*) as total FROM program")->fetch_assoc()['total'];
$totalActive = $conn->query("SELECT COUNT(*) as total FROM program WHERE StatusProgram='Aktif'")->fetch_assoc()['total'];
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | UniHub</title>

<style>
/* FONT ASAS ADALAH SEGOE UI */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
}

body {
    display: flex;
    background: #f4f6f9;
    color: #333333;
}

/* SIDEBAR REKAAN PREMIUM */
.sidebar {
    width: 260px;
    height: 100vh;
    background: #10224d;
    color: white;
    padding: 30px 20px;
    position: fixed;
    box-shadow: 4px 0 10px rgba(0,0,0,0.05);
}

/* LOGO DI SINI SAHAJA MENGGUNAKAN TIMES NEW ROMAN */
.logo {
    font-family: 'Times New Roman', Times, serif !important;
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 40px;
    letter-spacing: 0.5px;
}

.menu a {
    display: block;
    padding: 12px 18px;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 14px;
    font-weight: 600;
    transition: all 0.2s;
}

.menu a:hover,
.menu a.active {
    background: #ffffff;
    color: #10224d;
}

.logout {
    position: absolute;
    bottom: 30px;
    left: 20px;
    width: calc(100% - 40px);
    background: #ef4444;
    text-align: center;
    padding: 12px;
    border-radius: 8px;
    color: white;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    transition: background 0.2s;
}
.logout:hover { background: #dc2626; }

/* MAIN AREA */
.main {
    margin-left: 260px;
    width: calc(100% - 260px);
    padding: 40px;
}

/* TAJUK UTAMA DI SINI SAHAJA MENGGUNAKAN TIMES NEW ROMAN */
.header {
    margin-bottom: 35px;
}

.header h1 {
    color: #10224d;
    font-family: 'Times New Roman', Times, serif !important;
    font-size: 34px;
    font-weight: 700;
}

.header p {
    color: #64748b;
    font-size: 14px;
    margin-top: 4px;
}

/* STAT CARDS */
.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 35px;
}

.card {
    background: white;
    padding: 24px;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    border: 1px solid #e2e8f0;
}

.card h3 {
    color: #64748b;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 700;
}

.card .number {
    font-size: 32px;
    font-weight: 700;
    margin-top: 8px;
    color: #10224d;
}

/* TABLE CONTAINERS */
.table-box {
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    border: 1px solid #e2e8f0;
}

.table-box h2 {
    margin-bottom: 20px;
    color: #10224d;
    font-size: 20px;
    font-weight: 700;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    text-align: left;
    padding: 14px;
    background: #f8fafc;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    border-bottom: 1px solid #e2e8f0;
}

td {
    padding: 14px;
    border-bottom: 1px solid #f1f5f9;
    font-size: 14px;
    color: #333333;
}

tr:hover {
    background: #f8fafc;
}

/* STATUS BADGES */
.status {
    background: #fef3c7;
    color: #d97706;
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    display: inline-block;
}

/* BUTTON CONTROLS */
.btn {
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    display: inline-block;
    margin-right: 4px;
    transition: opacity 0.2s;
}

.approve { background: #10b981; color: white; }
.reject { background: #ef4444; color: white; }
.btn:hover { opacity: 0.85; }
</style>
</head>
<body>

<div class="sidebar">
    <div class="logo">🎓 UniHub</div>

    <div class="menu">
        <a href="dashboard.php" class="active">Urus Program</a>
        <a href="pengguna.php">Urus Pengguna</a>
        <a href="kategori.php">Urus Kategori</a>
    </div>

    <a href="../logout.php" class="logout">Log Keluar</a>
</div>

<div class="main">

    <div class="header">
        <h1>Admin Dashboard ⚙️</h1>
        <p>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>. Uruskan kelulusan program di sini.</p>
    </div>

    <div class="stats">
        <div class="card">
            <h3>Jumlah Program</h3>
            <div class="number"><?php echo $totalProgram; ?></div>
        </div>

        <div class="card">
            <h3>Menunggu Kelulusan</h3>
            <div class="number"><?php echo $totalPending; ?></div>
        </div>

        <div class="card">
            <h3>Program Aktif</h3>
            <div class="number"><?php echo $totalActive; ?></div>
        </div>
    </div>

    <div class="table-box">
        <h2>Program Menunggu Kelulusan</h2>

        <table>
            <thead>
                <tr>
                    <th>Nama Program</th>
                    <th>Penganjur</th>
                    <th>Tarikh</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()) { ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($row['NamaProgram']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td><?php echo date('d/m/Y', strtotime($row['TarikhProgram'])); ?></td>
                    <td><span class="status"><?php echo htmlspecialchars($row['StatusProgram']); ?></span></td>
                    <td>
                        <a class="btn" style="background:#3b82f6;color:white;" href="view_program.php?id=<?php echo $row['IDProgram']; ?>">Lihat Info</a>
                        <a class="btn approve" href="approve.php?id=<?php echo $row['IDProgram']; ?>">Approve</a>
                        <a class="btn reject" href="reject.php?id=<?php echo $row['IDProgram']; ?>">Reject</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>