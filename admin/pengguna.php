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
<html>
<head>
<title>Urus Pengguna</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    display:flex;
    background:#f8fafc;
}

/* SIDEBAR (SAME AS KATEGORI / PROGRAM) */
.sidebar{
    width:250px;
    height:100vh;
    background:linear-gradient(180deg,#0f172a,#1e293b);
    color:white;
    padding:25px;
    position:fixed;
}

.logo{
    font-size:24px;
    font-weight:bold;
    margin-bottom:40px;
}

.menu a{
    display:block;
    padding:14px 18px;
    color:#cbd5e1;
    text-decoration:none;
    border-radius:12px;
    margin-bottom:12px;
    transition:0.3s;
}

.menu a:hover,
.menu a.active{
    background:#6366f1;
    color:white;
}

.logout{
    position:absolute;
    bottom:30px;
    width:80%;
    background:#ef4444;
    text-align:center;
    padding:12px;
    border-radius:12px;
    color:white;
    text-decoration:none;
}

/* MAIN */
.main{
    margin-left:250px;
    width:calc(100% - 250px);
    padding:40px;
}

/* HEADER */
.header{
    margin-bottom:25px;
}

.header h2{
    font-size:30px;
    color:#1e293b;
}

.header p{
    color:#64748b;
    margin-top:6px;
}

/* TABLE BOX */
.table-box{
    background:white;
    border-radius:18px;
    padding:20px;
    box-shadow:0 8px 20px rgba(0,0,0,0.05);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th{
    text-align:left;
    padding:14px;
    background:#f1f5f9;
    color:#64748b;
    font-size:14px;
}

td{
    padding:14px;
    border-top:1px solid #e2e8f0;
    color:#0f172a;
}

tr:hover{
    background:#f8fafc;
}

/* BUTTONS */
.btn{
    padding:8px 12px;
    border-radius:10px;
    text-decoration:none;
    font-size:13px;
    font-weight:600;
}

.view{
    background:#3b82f6;
    color:white;
}

.delete{
    background:#ef4444;
    color:white;
}

.view:hover,
.delete:hover{
    opacity:0.85;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <div class="logo">🎓 UniHub</div>

    <div class="menu">
        <a href="dashboard.php">Urus Program</a>
        <a href="pengguna.php" class="active">Urus Pengguna</a>
        <a href="kategori.php">Urus Kategori</a>
    </div>

    <a href="../logout.php" class="logout">Log Keluar</a>
</div>

<!-- MAIN -->
<div class="main">

    <div class="header">
        <h2>Urus Pengguna</h2>
        <p>Senarai semua pengguna sistem UniHub</p>
    </div>

    <div class="table-box">
        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Peranan</th>
                <th>Tindakan</th>
            </tr>

            <?php while($row = $data->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['IDPengguna']; ?></td>
                <td><?php echo $row['nama']; ?></td>
                <td><?php echo $row['emel']; ?></td>

                <td>
                    <?php
                    if($row['peranan']=="Admin"){
                        echo "<span class='role admin'>Admin</span>";
                    } elseif($row['peranan']=="Penganjur"){
                        echo "<span class='role penganjur'>Penganjur</span>";
                    } else {
                        echo "<span class='role pelajar'>Pelajar</span>";
                    }
                    ?>
                </td>

                <td>
                     <!-- VIEW BUTTON -->
                    <a class="btn view"
                       href="view_user.php?id=<?php echo $row['IDPengguna']; ?>">
                       View
                    </a>

                    <!-- DELETE BUTTON -->
                    <a class="btn delete"
                       href="delete_pengguna.php?id=<?php echo $row['IDPengguna']; ?>"
                       onclick="return confirm('Padam pengguna ini?')">
                       Delete
                    </a>
                </td>
            </tr>
            <?php } ?>

        </table>

    </div>

</div>

</body>
</html>