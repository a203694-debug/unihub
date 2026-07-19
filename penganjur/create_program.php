<?php
session_start();
include '../config/db.php';

// CHECK LOGIN
if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Penganjur") {
    header("Location: ../login.php");
    exit();
}


if(isset($_POST['submit']) || isset($_POST['draft'])) {

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tarikh = $_POST['tarikh'];
    $masa = $_POST['masa'];
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $pautan = mysqli_real_escape_string($conn, $_POST['pautan']);
    $idKategori = $_POST['id_kategori'];

    $idPenganjur = $_SESSION['IDPengguna'];
    $tarikhCipta = date("Y-m-d");
    
    if ($tarikh < $tarikhCipta) {
        echo "<script>alert('Ralat: Tarikh program tidak boleh bertarikh sebelum hari ini!'); window.history.back();</script>";
        exit();
    }
    $statusProgram = isset($_POST['draft']) ? 'Draft' : 'Menunggu';

    if(empty($idKategori)){
        echo "<script>alert('Sila pilih kategori');</script>";
        exit();
    }

    $gambarBaru = ""; // Lalai kosong jika draf tiada gambar

    // PENGURUSAN GAMBAR (Wajib untuk hantar, Opsional untuk draf)
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0){
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        $gambarBaru = time() . "_" . $gambar;
        $folder = "../uploads/" . $gambarBaru;

        $allowed = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($gambarBaru, PATHINFO_EXTENSION));

        if(!in_array($ext, $allowed)){
            echo "<script>alert('Hanya format JPG, PNG, WEBP dibenarkan');</script>";
            exit();
        }

        if(!move_uploaded_file($tmp, $folder)){
            echo "<script>alert('Gagal memuat naik gambar');</script>";
            exit();
        }
    } else {
        // Jika pengguna tekan 'Hantar' tetapi tiada gambar, sekat kemasukan
        if(isset($_POST['submit'])) {
            echo "<script>alert('Sila memuat naik gambar poster program');</script>";
            exit();
        }
    }

    // INSERT INTO DATABASE
    $sql = "INSERT INTO program 
    (NamaProgram, Deskripsi, TarikhProgram, MasaProgram, Lokasi, PautanProgram, IDKategori, IDPenganjur, StatusProgram, TarikhCipta, Gambar)
    VALUES 
    ('$nama', '$deskripsi', '$tarikh', '$masa', '$lokasi', '$pautan', '$idKategori', '$idPenganjur', '$statusProgram', '$tarikhCipta', '$gambarBaru')";

    if($conn->query($sql)) {
        $mesej = isset($_POST['draft']) ? 'Program disimpan sebagai draf!' : 'Program berjaya dihantar untuk kelulusan!';
        echo "<script>alert('$mesej'); window.location='dashboard.php';</script>";
    } else {
        echo "ERROR: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Cipta Program | UniHub</title>
<style>
    /* SELARASKAN FONT ASAS KEPADA SANS-SERIF KEMAS */
    * { box-sizing: border-box; font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif; }
    body {
        background: #f4f6f9;
        margin: 0;
        padding: 40px;
        color: #333333;
    }
    
    .form-box {
        max-width: 750px;
        margin: auto;
        background: white;
        padding: 40px;
        border-radius: 14px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        border: 1px solid #e2e8f0;
    }
    
    /* TAJUK MENGGUNAKAN TIMES NEW ROMAN JALUR SERIF ELEGAN */
    .header h2 { 
        margin: 0; 
        color: #10224d; 
        font-family: 'Times New Roman', Times, serif !important; 
        font-size: 30px;
        font-weight: 700;
    }
    .header p { margin-top: 5px; font-size: 14px; color: #64748b; margin-bottom: 25px; }
    
    .section { 
        margin-top: 30px; 
        padding-top: 15px;
    }
    
    .section-title { 
        font-size: 15px; 
        font-weight: 700; 
        color: #10224d; 
        margin-bottom: 15px; 
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 6px;
    }
    
    label { display: block; margin-top: 14px; font-size: 13px; font-weight: 600; color: #475569; }
    
    input, textarea, select { 
        width: 100%; 
        padding: 11px 14px; 
        margin-top: 6px; 
        border-radius: 8px; 
        border: 1px solid #cbd5e1; 
        box-sizing: border-box; 
        font-size: 14px;
        background-color: #ffffff;
        color: #333333;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    
    input:focus, textarea:focus, select:focus {
        outline: none;
        border-color: #10224d;
        box-shadow: 0 0 0 3px rgba(16, 34, 77, 0.1);
    }
    
    textarea { height: 120px; resize: vertical; }
    .row { display: flex; gap: 15px; }
    
    /* REKAAN BOX MUAT NAIK POSTER YANG KEMAS */
    .upload-box { 
        margin-top: 8px; 
        border: 2px dashed #cbd5e1; 
        padding: 25px; 
        text-align: center; 
        border-radius: 8px; 
        background: #f8fafc; 
        cursor: pointer; 
        display: block; 
        font-size: 14px;
        color: #64748b;
        font-weight: 600;
        transition: background 0.2s, border-color 0.2s;
    }
    .upload-box:hover { background: #f1f5f9; border-color: #10224d; color: #10224d; }
    .upload-box input { display: none; }
    
    .preview { width: 100%; height: 220px; object-fit: cover; margin-top: 15px; border-radius: 8px; display: none; border: 1px solid #e2e8f0; }
    
    /* BAHAGIAN BUTANG KAWALAN */
    .btn-container { margin-top: 35px; display: flex; gap: 12px; }
    button, .btn-back { padding: 12px 20px; border-radius: 8px; border: none; cursor: pointer; font-weight: 600; font-size: 14px; transition: background 0.2s; }
    
    .btn-submit { flex: 2; background: #10224d; color: white; }
    .btn-submit:hover { background: #1a357a; }
    
    .btn-draft { flex: 1.5; background: #f59e0b; color: white; }
    .btn-draft:hover { background: #d97706; }
    
    .btn-back { 
        flex: 1; 
        text-align: center; 
        background: #ffffff; 
        text-decoration: none; 
        color: #333333; 
        border: 1px solid #cbd5e1;
        display: inline-block;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }
    .btn-back:hover { background: #f4f6f9; }
</style>
</head>
<body>

<div class="form-box">
    <div class="header">
        <h2>➕ Cipta Program</h2>
        <p>Isi maklumat program dengan lengkap atau simpan sebagai draf dahulu.</p>
    </div>

<form method="POST" enctype="multipart/form-data">
    <div class="section">
        <div class="section-title">Maklumat Program</div>
        <label>Nama Program</label>
        <input type="text" name="nama" required>

        <label>Kategori</label>
        <select name="id_kategori" required>
            <option value="">-- Pilih Kategori --</option>
            <?php
            $catQuery = $conn->query("SELECT * FROM kategori_program");
            while($cat = $catQuery->fetch_assoc()){
                echo "<option value='{$cat['IDKategori']}'>{$cat['NamaKategori']}</option>";
            }
            ?>
        </select>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required></textarea>
    </div>

    <div class="section">
        <div class="section-title">Tarikh & Masa</div>
        <div class="row">
            <div style="flex:1;">
                <label>Tarikh</label>
                <input type="date" name="tarikh" min="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div style="flex:1;">
                <label>Masa</label>
                <input type="time" name="masa" required>
            </div>
        </div>

        <label>Lokasi</label>
        <input type="text" name="lokasi" required>

        <label>Pautan Program</label>
        <input type="url" name="pautan">
    </div>

    <div class="section">
        <div class="section-title">Poster Program</div>
        <label class="upload-box">
            📁 Klik untuk memuat naik gambar
            <input type="file" name="gambar" accept="image/*" onchange="previewImage(event)">
        </label>
        <img id="preview" class="preview">
    </div>

    <div class="btn-container">
        <a href="dashboard.php" class="btn-back">Batal</a>
        <button type="submit" name="draft" class="btn-draft">📂 Simpan Draf</button>
        <button type="submit" name="submit" class="btn-submit">🚀 Hantar Program</button>
    </div>
</form>
</div>

<script>
function previewImage(event){
    let img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = "block";
}
</script>
</body>
</html>