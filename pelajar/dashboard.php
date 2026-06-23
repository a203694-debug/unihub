<?php
session_start();

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Pelajar") {
    header("Location: ../login.php");
    exit();
}

include '../config/db.php';

$savedCount = $conn->query("
    SELECT COUNT(*) as total
    FROM simpan_program
    WHERE IDPengguna='{$_SESSION['IDPengguna']}'
")->fetch_assoc()['total'];

$registerCount = $conn->query("
    SELECT COUNT(*) as total
    FROM pendaftaran
    WHERE IDPengguna='{$_SESSION['IDPengguna']}'
")->fetch_assoc()['total'];

// Dapatkan IDKategori rawak sebagai "Simulasi Minat" student untuk demo rekomendasi
$kategori_query = $conn->query("SELECT IDKategori FROM program WHERE StatusProgram='Aktif' ORDER BY RAND() LIMIT 1");
$kategori_data = $kategori_query->fetch_assoc();
$minat_pelajar = $kategori_data['IDKategori'] ?? '';
$latestProgram = $conn->query("
SELECT *
FROM program
WHERE StatusProgram='Aktif'
ORDER BY TarikhCipta DESC
LIMIT 1
");

$latest = $latestProgram->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UniHub Student Dashboard</title>

<style>
/* MODERN BASE STYLING */
body {
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
    margin: 0;
    background: #f8fafc;
    color: #1e293b;
}

/* NAVBAR WITH MODERN DARK BLUE GRADIENT & SEMI-TRANSPARENT */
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
    font-weight: 700; /* Ditingkatkan sedikit rupa premium tapi tak terlalu tebal */
    letter-spacing: -0.5px;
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
}

.icon:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: scale(1.05);
}

.user-box {
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 8px 16px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500; /* Dikurangkan ketebalan */
}

.logout {
    background: #ef4444;
    padding: 8px 16px;
    border-radius: 10px;
    color: white;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s ease;
}

.logout:hover {
    background: #dc2626;
    transform: translateY(-1px);
}

/* FLOATING NOTIFICATION BOX */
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
    font-weight: 600; /* Dikurangkan ketebalan */
    background: #f8fafc;
    border-bottom: 1px solid #edf2f7;
    color: #0f172a;
    font-size: 14px;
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

/* CONTAINER */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 40px 20px;
}

h2 {
    font-size: 24px;
    font-weight: 700; /* Sederhana tebal, nampak clean */
    color: #0f172a;
    letter-spacing: -0.5px;
    margin-bottom: 24px;
}

/* SEARCH & FILTER LAYOUT */
.search-container {
    display: flex;
    gap: 14px;
    margin-bottom: 32px;
}

#kategoriFilter{
    padding:14px;
    border-radius:12px;
    border:1px solid #cbd5e1;
    background:white;
    min-width:180px;
}

.search-box {
    flex: 1;
}

.search-box input {
    width: 100%;
    padding: 14px 20px;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    background: white;
    font-size: 14px;
    color: #1e293b;
    box-sizing: border-box;
    transition: all 0.2s ease;
}

.search-box input:focus {
    outline: none;
    border-color: #1e3a8a;
    box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.15);
}

/* PREMIUM DARK BLUE FILTER BUTTON */
.filter-btn {
    padding: 0 24px;
    background: white;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 600; /* Dikurangkan dari 700 */
    font-size: 14px;
    color: #1e3a8a; /* Tukar ke dark blue */
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.filter-btn:hover {
    border-color: #1e3a8a;
    background: #eff6ff;
}

.filter-btn.active {
    background: #1e3a8a; /* Tukar ke dark blue */
    color: white;
    border-color: #1e3a8a;
    box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25);
}

/* GRID SYSTEM */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 28px;
}

/* PREMIUM MODERN CARD DESIGN */
.card {
    background: white;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
    border: 1px solid #e2e8f0;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    flex-direction: column;
}

.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.09);
    border-color: #cbd5e1;
}

.card .img-wrapper {
    width: 100%;
    height: 180px;
    overflow: hidden;
    background: #e2e8f0;
}

.card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.card:hover img {
    transform: scale(1.06);
}

.card-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.card h3 {
    margin: 0 0 8px 0;
    font-size: 17px;
    font-weight: 600; /* FON DIKECILKAN / DINIPISKAN supaya tak nampak serabut */
    color: #0f172a;
    line-height: 1.4;
}

.meta {
    font-size: 12px;
    color: #64748b;
    margin-top: 4px;
    line-height: 1.6;
    font-weight: 500;
}

.desc {
    font-size: 13px;
    color: #475569;
    margin-top: 12px;
    margin-bottom: 16px;
    line-height: 1.6;
    height: 60px;
    overflow: hidden;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
}

/* BUTTON FOLLOW THEME DARK BLUE */
.btn {
    display: block;
    margin-top: auto;
    padding: 12px;
    background: #1e3a8a; /* Dark Blue */
    color: white;
    text-align: center;
    border-radius: 10px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600; /* Font sederhana kemas */
    transition: all 0.2s ease;
}

.btn:hover {
    background: #1d4ed8;
    box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25);
}

/* FLOATING BOT BUTTON */
.bot-btn {
    position: fixed;
    bottom: 24px;
    right: 24px;
    background: #1e3a8a; /* Dark Blue */
    color: white;
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 24px;
    cursor: pointer;
    box-shadow: 0 4px 20px rgba(30, 58, 138, 0.3);
    transition: all 0.2s ease;
    z-index: 999;
}

.bot-btn:hover {
    transform: scale(1.1);
    background: #1d4ed8;
}

/* CHATBOT WINDOW YANG BETUL-BETUL BESAR & LUAS */
.chat-container {
    display: none;
    position: fixed;
    /* Sentiasa buka di tengah-tengah skrin sedikit ke kanan */
    top: calc(50vh - 340px); 
    left: calc(50vw - 325px);
    width: 650px;       /* Lebar dinaikkan ke 650px (Memang luas!) */
    height: 680px;      /* Tinggi dinaikkan ke 680px */
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(12px);
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 25px 60px rgba(15, 23, 42, 0.3);
    border: 1px solid rgba(0, 0, 0, 0.1);
    z-index: 1000;
}

/* Header kekal kemas */
.chat-header {
    background: #1e3a8a;
    color: white;
    padding: 20px 24px;
    font-weight: 600;
    font-size: 16px;
    cursor: move;
    display: flex;
    justify-content: space-between;
    align-items: center;
    user-select: none;
}

/* Body chat automatik ikut saiz besar */
.chat-body {
    height: 500px;          /* Diturunkan dari 520px supaya ada ruang bernafas kat bawah */
    overflow-y: auto;
    padding: 24px;
    background: #f8fafc;
    scroll-behavior: smooth;
}

.bot-message,
.user-message {
    padding: 12px 16px;
    border-radius: 14px;
    margin-bottom: 12px;
    max-width: 80%;
    font-size: 13.5px;
    line-height: 1.5;
}

.bot-message {
    background: white;
    color: #1e293b;
    border-bottom-left-radius: 4px;
    border: 1px solid #e2e8f0;
}

.user-message {
    background: #1e3a8a; /* Dark Blue */
    color: white;
    margin-left: auto;
    border-bottom-right-radius: 4px;
}

/* TEMPAT INPUT MESEJ DI-UPGRADE (FLOATING & TINGGI SIKIT) */
.chat-footer {
    display: flex;
    gap: 12px;
    padding: 14px 20px;
    margin: 0 16px 16px 16px; /* Ada jarak (margin) dari dinding kiri, kanan, & bawah window */
    background: #ffffff;
    border: 1px solid #e2e8f0; /* Tukar jadi border penuh keliling sebab dia dah terapung */
    border-radius: 16px;       /* Lekukan yang kemas */
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03); /* Sedikit shadow biar nampak terapung */
}

/* Kotak taip mesej */
.chat-footer input {
    flex: 1;
    padding: 10px 14px;
    border: none;             /* Buang border asal sebab kita guna border footer */
    background: transparent;  /* Biar dia blend-in dengan footer putih */
    font-size: 14px;
    color: #1e293b;
}

.chat-footer input:focus {
    outline: none;            /* Tak payah border biru menyala sebab footer dah cantik */
}

/* Butang Hantar */
.chat-footer button {
    background: #1e3a8a;
    color: white;
    border: none;
    padding: 0 20px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    font-size: 13.5px;
    transition: background 0.2s;
}

.chat-footer button:hover {
    background: #1d4ed8;
}
</style>
</head>

<body>

<div class="navbar">
    <div class="brand">🎓 UniHub</div>

    <div class="nav-right">
        <div class="icon" onclick="toggleNotif()">🔔</div>

        <div class="notif-box" id="notifBox">
            <div class="notif-header">Notifications</div>
            <?php
            $id_pelajar = $_SESSION['IDPengguna']; 
            
            // Query data notifikasi real-time
            $notif_result = $conn->query("SELECT * FROM notifikasi WHERE IDPengguna = '$id_pelajar' ORDER BY TarikhHantar DESC LIMIT 5");

            if($notif_result && $notif_result->num_rows > 0) {
                while($notif_row = $notif_result->fetch_assoc()) {
                    echo "<div class='notif-item'>📢 " . htmlspecialchars($notif_row['Mesej']) . "</div>";
                }
            } else {
                // Teks backup asal milik kau sekiranya DB tiada rekod data
                echo "<div class='notif-item'>📢 New program available</div>";
                echo "<div class='notif-item'>🎓 Explore latest events</div>";
            }
            ?>
        </div>

        <div class="user-box">
            <?php echo $_SESSION['nama']; ?>
        </div>
<a href="saved_program.php"
style="
background:#10b981;
padding:8px 14px;
border-radius:10px;
color:white;
text-decoration:none;
font-size:13px;
font-weight:600;
">
📂 Saved (<?php echo $savedCount; ?>)
</a>

<a href="my_registration.php"
style="
background:#3b82f6;
padding:8px 14px;
border-radius:10px;
color:white;
text-decoration:none;
font-size:13px;
font-weight:600;
">
📋 My Programs (<?php echo $registerCount; ?>)
</a>
        <a href="../logout.php" class="logout">Logout</a>
    </div>
</div>

<div class="container">

<?php if($latest){ ?>
<div style="
background:linear-gradient(135deg,#1e3a8a,#2563eb);
color:white;
padding:30px;
border-radius:20px;
margin-bottom:30px;
position:relative;
overflow:hidden;
">

<div style="
position:absolute;
top:15px;
right:15px;
background:#f59e0b;
padding:6px 12px;
border-radius:20px;
font-size:12px;
font-weight:bold;
">
🔥 MOST RECENTLY ADDED
</div>

<h2 style="color:white;margin:0;">
<?php echo $latest['NamaProgram']; ?>
</h2>

<p>
<?php echo substr($latest['Deskripsi'],0,120); ?>...
</p>

<a href="program_detail.php?id=<?php echo $latest['IDProgram']; ?>"
style="
display:inline-block;
background:white;
color:#1e3a8a;
padding:10px 20px;
border-radius:10px;
text-decoration:none;
font-weight:bold;
">
Lihat Program
</a>

</div>
<?php } ?>

<h2>📢 Explore Programs</h2>

<div class="search-container">

    <div class="search-box">
        <input type="text" id="search" placeholder="Search program...">
    </div>

    <!-- FILTER KATEGORI -->
    <select id="kategoriFilter" onchange="filterPrograms()">

        <option value="">Semua Kategori</option>

        <?php
        $kategoriList = $conn->query("
            SELECT *
            FROM kategori_program
        ");

        while($k = $kategoriList->fetch_assoc()){
        ?>

        <option value="<?php echo $k['IDKategori']; ?>">
            <?php echo $k['NamaKategori']; ?>
        </option>

        <?php } ?>

    </select>

    <button class="filter-btn" id="recommendBtn" onclick="toggleRecommend()">
        ✨ Disyorkan Untuk Anda
    </button>

</div>

<div class="grid" id="programList">

<?php
$result = $conn->query("SELECT * FROM program WHERE StatusProgram='Aktif'");

while($row = $result->fetch_assoc()) {
    $is_recommended = ($row['IDKategori'] == $minat_pelajar) ? 'yes' : 'no';
?>

<div class="card" data-kategori="<?php echo $row['IDKategori']; ?>" data-recommended="<?php echo $is_recommended; ?>">
    <div class="img-wrapper">
        <img src="../uploads/<?php echo $row['Gambar']; ?>" alt="Gambar Program">
    </div>

    <div class="card-content">
        <h3><?php echo $row['NamaProgram']; ?></h3>

        <div class="meta">
            📅 <?php echo $row['TarikhProgram']; ?><br>
            📍 <?php echo $row['Lokasi']; ?>
        </div>

        <div class="desc">
            <?php echo $row['Deskripsi']; ?>
        </div>

        <a href="program_detail.php?id=<?php echo $row['IDProgram']; ?>" class="btn">
    Lihat Butiran
</a>
            <a href="save_program.php?id=<?php echo $row['IDProgram']; ?>"
class="btn"
style="background:#10b981;margin-top:10px;">
💾 Simpan
</a>
        </a>
    </div>
</div>

<?php } ?>

</div>

</div>

<div class="bot-btn" onclick="toggleBot()">🤖</div>

<script>
let showOnlyRecommended = false;

// LOGIK TAPIS REKOMENDASI (100% SAMA SEPERTI ASAL)
function toggleRecommend() {
    let btn = document.getElementById('recommendBtn');
    showOnlyRecommended = !showOnlyRecommended;
    
    if(showOnlyRecommended) {
        btn.classList.add('active');
    } else {
        btn.classList.remove('active');
    }
    
    filterPrograms();
}

function filterPrograms() {
    let searchInput = document.getElementById('search').value.toLowerCase();
    let kategori = document.getElementById('kategoriFilter').value;
    let cards = document.querySelectorAll('.card');

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        let isRecData = card.getAttribute('data-recommended');
        let cardKategori = card.getAttribute('data-kategori');
        let kategoriMatch = kategori === "" || cardKategori === kategori;
        
        let matchesSearch = text.includes(searchInput);
        let matchesRecommend = !showOnlyRecommended || (showOnlyRecommended && isRecData === 'yes');
        
        if(matchesSearch && matchesRecommend && kategoriMatch) {
            card.style.display = "flex"; /* Ditukar ke flex supayas susunan card content modern uniform */
        } else {
            card.style.display = "none";
        }
    });
}

// EVENT SEARCH
document.getElementById('search').addEventListener('keyup', filterPrograms);

// NOTIF TOGGLE
function toggleNotif() {
    let box = document.getElementById("notifBox");
    box.style.display = (box.style.display === "block") ? "none" : "block";
}

// CHATBOT TOGGLE
function toggleBot(){
    let box = document.getElementById("chatBox");
    if(box.style.display=="block"){
        box.style.display="none";
    }else{
        box.style.display="block";
    }
}

function sendMessage(){
    let msg = document.getElementById("userMessage").value;
    if(msg.trim() === "") return;

    document.getElementById("chatBody").innerHTML += "<div class='user-message'>" + msg + "</div>";
    document.getElementById("userMessage").value = "";

    fetch("chatbot_process.php", {
        method: "POST",
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: "message=" + encodeURIComponent(msg)
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("chatBody").innerHTML += "<div class='bot-message'>" + data + "</div>";
        document.getElementById("chatBody").scrollTop = document.getElementById("chatBody").scrollHeight;
    });
}
</script>

<div class="chat-container" id="chatBox">
    <div class="chat-header">🤖 UniHub Assistant</div>
    <div class="chat-body" id="chatBody">
        <div class="bot-message">Hi! Tanya saya tentang program 😊</div>
    </div>
    <div class="chat-footer">
    <input type="text" id="userMessage" placeholder="Taip soalan..." onkeydown="if(event.key === 'Enter') sendMessage()">
    <button onclick="sendMessage()">Hantar</button>
</div>
</div>

</body>
</html>