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
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard | UniHub</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    display: flex;
    background: #f8fafc;
}

/* SIDEBAR */
.sidebar {
    width: 250px;
    height: 100vh;
    background: linear-gradient(180deg,#0f172a,#1e293b);
    color: white;
    padding: 25px;
    position: fixed;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 40px;
}

.menu a {
    display: block;
    padding: 14px 18px;
    color: #cbd5e1;
    text-decoration: none;
    border-radius: 12px;
    margin-bottom: 12px;
    transition: 0.3s;
}

.menu a:hover,
.menu a.active {
    background: #6366f1;
    color: white;
}

.logout {
    position: absolute;
    bottom: 30px;
    width: 80%;
    background: #ef4444;
    text-align: center;
    padding: 12px;
    border-radius: 12px;
    color: white;
    text-decoration: none;
}

/* MAIN */
.main {
    margin-left: 250px;
    width: calc(100% - 250px);
    padding: 35px;
}

.header {
    margin-bottom: 30px;
}

.header h1 {
    color: #1e293b;
}

.header p {
    color: #64748b;
}

/* STATS */
.stats {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 20px;
    margin-bottom: 35px;
}

.card {
    background: white;
    padding: 22px;
    border-radius: 18px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

.card h3 {
    color: #64748b;
    font-size: 14px;
}

.card .number {
    font-size: 32px;
    font-weight: bold;
    margin-top: 10px;
    color: #0f172a;
}

/* TABLE */
.table-box {
    background: white;
    border-radius: 18px;
    padding: 25px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
}

.table-box h2 {
    margin-bottom: 20px;
    color: #1e293b;
}

table {
    width: 100%;
    border-collapse: collapse;
}

th {
    text-align: left;
    padding: 15px;
    background: #f8fafc;
    color: #64748b;
    font-size: 14px;
}

td {
    padding: 15px;
    border-top: 1px solid #e2e8f0;
}

tr:hover {
    background: #f8fafc;
}

/* STATUS */
.status {
    background: #fef3c7;
    color: #b45309;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

/* BUTTONS */
.btn {
    padding: 8px 14px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
}

.approve {
    background: #22c55e;
    color: white;
}

.reject {
    background: #ef4444;
    color: white;
}

.btn:hover {
    opacity: 0.85;
}
</style>
</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">🎓 UniHub</div>

    <div class="menu">
    <a href="dashboard.php" class="active">Urus Program</a>
    <a href="pengguna.php">Urus Pengguna</a>
    <a href="kategori.php">Urus Kategori</a>
    
</div>

    <a href="../logout.php" class="logout">Log Keluar</a>
</div>

<!-- MAIN -->
<div class="main">

    <div class="header">
        <h1>Admin Dashboard ⚙️</h1>
        <p>Welcome, <?php echo $_SESSION['nama']; ?>. Manage program approvals here.</p>
    </div>

    <!-- STAT CARDS -->
    <div class="stats">
        <div class="card">
            <h3>Total Program</h3>
            <div class="number"><?php echo $totalProgram; ?></div>
        </div>

        <div class="card">
            <h3>Menunggu Approval</h3>
            <div class="number"><?php echo $totalPending; ?></div>
        </div>

        <div class="card">
            <h3>Program Aktif</h3>
            <div class="number"><?php echo $totalActive; ?></div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-box">
        <h2>Program Menunggu Approval</h2>

        <table>
            <tr>
                <th>Nama Program</th>
<th>Penganjur</th>
<th>Tarikh</th>
<th>Status</th>
<th>Tindakan</th>
            </tr>

            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['NamaProgram']; ?></td>
<td><?php echo $row['nama']; ?></td>
<td><?php echo $row['TarikhProgram']; ?></td>
                <td><span class="status"><?php echo $row['StatusProgram']; ?></span></td>
                <td>
    <a class="btn" style="background:#3b82f6;color:white;" href="view_program.php?id=<?php echo $row['IDProgram']; ?>">Lihat Info</a>
    <a class="btn approve" href="approve.php?id=<?php echo $row['IDProgram']; ?>">Approve</a>
    <a class="btn reject" href="reject.php?id=<?php echo $row['IDProgram']; ?>">Reject</a>
</td>
            </tr>
            <?php } ?>
        </table>
    </div>

</div>

</body>
</html>