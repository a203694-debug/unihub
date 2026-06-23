<?php
session_start();

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Pelajar") {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';

// Ambil senarai kategori untuk dropdown filter
$kategoriRes = $conn->query("SELECT * FROM kategori_program");
?>

<!DOCTYPE html>
<html>
<head>
<title>UniHub Student Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
:root {
    --primary: #6366f1;
    --text-main: #1e293b;
    --text-muted: #64748b;
    --bg: #f8fafc;
}

body {
    font-family: 'Inter', sans-serif;
    margin: 0;
    background: var(--bg);
    color: var(--text-main);
}

/* NAVBAR */
.navbar {
    background: white;
    padding: 12px 60px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #f1f5f9;
}

.brand {
    font-size: 22px;
    font-weight: 800;
    color: #4f46e5;
}

.nav-center {
    flex: 0 1 550px;
    display: flex;
    gap: 60px;
    align-items: center;
}

.search-wrapper {
    position: relative;
    flex: 1;
}

.nav-center input {
    width: 100%;
    padding: 10px 18px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #f1f5f9;
    outline: none;
}

/* FILTER DROPDOWN STYLE */
.filter-select {
    padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #f1f5f9;
            color: var(--text-main);
            cursor: pointer;
            outline: none;
            min-width: 160px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
}

.nav-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.icon { cursor: pointer; font-size: 20px; opacity: 0.7; }

.user-pill {
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
}

.avatar {
    width: 35px; height: 35px;
    background: #6366f1; color: white;
    border-radius: 50%; display: flex;
    align-items: center; justify-content: center;
}

/* CARDS */
.container { padding: 0 60px 60px 60px; }
.hero { text-align: center; padding: 40px 20px; }
.hero h1 {
    font-size: 36px;
    background: linear-gradient(90deg, #6366f1, #a855f7);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 10px;
}

.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 30px;
}

.card {
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    transition: 0.3s ease;
    border: 1px solid #f1f5f9;
}

.card-img-wrapper { position: relative; height: 200px; }
.card img { width: 100%; height: 100%; object-fit: cover; }

/* KATEGORI LABEL ATAS GAMBAR */
.tag {
    position: absolute; top: 15px; right: 15px;
    background: rgba(255,255,255,0.95);
    padding: 5px 14px; border-radius: 10px;
    font-size: 11px; font-weight: 700; color: #4f46e5;
    text-transform: uppercase;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.card-content { padding: 25px; }
.btn-reg {
    display: block; background: #6366f1; color: white;
    text-align: center; padding: 14px; border-radius: 14px;
    text-decoration: none; font-weight: 600;
}

.bot-btn {
    position: fixed; bottom: 30px; right: 30px;
    background: #6366f1; color: white;
    width: 60px; height: 60px; border-radius: 18px;
    display: flex; align-items: center; justify-content: center;
    font-size: 28px; cursor: pointer;
}
</style>
</head>

<body>

<div class="navbar">
    <div class="brand">UniHub</div>

    <div class="nav-center">
        <div class="search-wrapper">
            <input type="text" id="search" placeholder="🔍 Cari program impian...">
        </div>
        
        <select id="filterKategori" class="filter-select">
            <option value="">Semua Kategori</option>
            <?php while($cat = $kategoriRes->fetch_assoc()): ?>
                <option value="<?php echo $cat['NamaKategori']; ?>">
                    <?php echo $cat['NamaKategori']; ?>
                </option>
            <?php endwhile; ?>
        </select>
    </div>

    <div class="nav-right">
        <div class="icon">🔔</div>
        <div class="user-pill">
            <span><?php echo $_SESSION['nama']; ?></span>
            <div class="avatar"><?php echo strtoupper(substr($_SESSION['nama'], 0, 1)); ?></div>
        </div>
        <a href="../logout.php" style="text-decoration:none; color:gray; font-size:13px;">Logout</a>
    </div>
</div>

<div class="hero">
    <h1>Selamat Datang ke UniHub!</h1>
    <p>Terokai ribuan program menarik yang direkomendasikan khas untuk anda.</p>
</div>

<div class="container">
    <div class="grid" id="programList">

    <?php
    // Query asal dengan JOIN untuk dapatkan NamaKategori
    $sql = "SELECT program.*, kategori_program.NamaKategori 
            FROM program 
            LEFT JOIN kategori_program ON program.IDKategori = kategori_program.IDKategori
            WHERE program.StatusProgram='Aktif'";
    $result = $conn->query($sql);

    while($row = $result->fetch_assoc()) {
    ?>

    <div class="card" data-category="<?php echo $row['NamaKategori']; ?>">
        <div class="card-img-wrapper">
            <img src="../uploads/<?php echo $row['Gambar']; ?>">
            <span class="tag"><?php echo $row['NamaKategori'] ?? 'Umum'; ?></span>
        </div>

        <div class="card-content">
            <h3><?php echo $row['NamaProgram']; ?></h3>
            <div style="color:gray; font-size:13px; margin: 10px 0;">
                📅 <?php echo date("d M Y", strtotime($row['TarikhProgram'])); ?>
            </div>
            <p style="font-size:14px; color:#64748b;"><?php echo $row['Deskripsi']; ?></p>

            <a href="track_click.php?id=<?php echo $row['IDProgram']; ?>" target="_blank" class="btn-reg">
                Lihat Butiran
            </a>
        </div>
    </div>

    <?php } ?>

    </div>
</div>

<div class="bot-btn" onclick="openBot()">🤖</div>

<script>
// Fungsi Search & Filter sekali gus
function filterPrograms() {
    let searchValue = document.getElementById('search').value.toLowerCase();
    let filterValue = document.getElementById('filterKategori').value.toLowerCase();
    let cards = document.querySelectorAll('.card');

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        let category = card.getAttribute('data-category').toLowerCase();
        
        let matchSearch = text.includes(searchValue);
        let matchFilter = filterValue === "" || category === filterValue;

        if(matchSearch && matchFilter) {
            card.style.display = "block";
        } else {
            card.style.display = "none";
        }
    });
}

document.getElementById('search').addEventListener('keyup', filterPrograms);
document.getElementById('filterKategori').addEventListener('change', filterPrograms);

function openBot() { alert("Chatbot coming soon 🤖"); }
</script>

</body>
</html>