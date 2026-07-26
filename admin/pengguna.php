<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Admin"){
    header("Location: ../login.php");
    exit();
}

/* GET USERS */
$data = $conn->query("SELECT * FROM pengguna ORDER BY IDPengguna DESC");
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Urus Pengguna | UniHub</title>

<style>
/* KEKALKAN SEGOE UI UNTUK SEMUA TEKS AM */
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

/* TUKAR LOGO TEPI SAHAJA KEPADA TIMES NEW ROMAN */
.logo {
    font-family: 'Times New Roman', Times, serif !important;
    font-size: 24px;
    font-weight: bold;
    margin-bottom: 40px;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px;
}

.role-badge {
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif !important;
    font-size: 11px;
    font-weight: 600;
    background: rgba(255, 255, 255, 0.15);
    color: #fbbf24;
    padding: 3px 8px;
    border-radius: 12px;
    border: 1px solid rgba(251, 191, 36, 0.4);
    margin-left: 2px;
}

.user-box {
    position: absolute;
    bottom: 85px;
    left: 20px;
    width: calc(100% - 40px);
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 10px 14px;
    border-radius: 8px;
    font-size: 13.5px;
    font-weight: 600;
    color: #ffffff;
    display: flex;
    align-items: center;
    gap: 8px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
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

/* TUKAR TAJUK ATAS SAHAJA KEPADA TIMES NEW ROMAN */
.header {
    margin-bottom: 35px;
}

.header h2 {
    color: #10224d;
    font-family: 'Times New Roman', Times, serif !important;
    font-size: 32px;
    font-weight: 700;
}

.header p {
    color: #64748b;
    font-size: 14px;
    margin-top: 4px;
}

/* TABLE CONTAINER BOX */
.table-box {
    background: white;
    border-radius: 12px;
    padding: 30px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    border: 1px solid #e2e8f0;
}

/* TABLE STYLE */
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

/* BADGES PERANAN */
.role {
    padding: 4px 10px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    display: inline-block;
}

.role.admin { background: #fee2e2; color: #ef4444; }
.role.penganjur { background: #e0f2fe; color: #0284c7; }
.role.pelajar { background: #dcfce7; color: #16a34a; }

/* BUTTONS STYLE */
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

.view { background: #3b82f6; color: white; }
.delete { background: #ef4444; color: white; }
.btn:hover { opacity: 0.85; }
</style>
</head>

<body>

<div class="sidebar">
    <div class="logo">🎓 UniHub</div>

    <div class="menu">
        <a href="dashboard.php">Urus Program</a>
        <a href="pengguna.php" class="active">Urus Pengguna</a>
        <a href="kategori.php">Urus Kategori</a>
    </div>

    <a href="../logout.php" class="logout">Log Keluar</a>
</div>

<div class="main">

    <div class="header">
        <h2>Urus Pengguna</h2>
        <p>Senarai semua pengguna sistem UniHub</p>
    </div>

    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Peranan</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $data->fetch_assoc()) { ?>
                <tr>
                    <td><strong>#<?php echo htmlspecialchars($row['IDPengguna']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>
                    <td><?php echo htmlspecialchars($row['emel']); ?></td>

                    <td>
                        <?php
                        if($row['peranan'] == "Admin"){
                            echo "<span class='role admin'>Admin</span>";
                        } elseif($row['peranan'] == "Penganjur"){
                            echo "<span class='role penganjur'>Penganjur</span>";
                        } else {
                            echo "<span class='role pelajar'>Pelajar</span>";
                        }
                        ?>
                    </td>

                    <td>
                        <a class="btn view" href="view_user.php?id=<?php echo $row['IDPengguna']; ?>">Lihat</a>
                        <a class="btn delete" 
                           href="delete_pengguna.php?id=<?php echo $row['IDPengguna']; ?>"
                           onclick="return confirm('Padam pengguna ini?')">Buang</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

</div>

</body>
</html>