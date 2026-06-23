<?php
session_start();
include '../config/db.php';

// CHECK LOGIN
if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Penganjur") {
    header("Location: ../login.php");
    exit();
}

// SUBMIT FORM
if(isset($_POST['submit'])) {

    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tarikh = $_POST['tarikh'];
    $masa = $_POST['masa'];
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $pautan = mysqli_real_escape_string($conn, $_POST['pautan']);
    $idKategori = $_POST['id_kategori'];

    $idPenganjur = $_SESSION['IDPengguna'];
    $tarikhCipta = date("Y-m-d");

    // VALIDATE
    if(empty($idKategori)){
        echo "<script>alert('Sila pilih kategori');</script>";
        exit();
    }

    if(!isset($_FILES['gambar']) || $_FILES['gambar']['error'] != 0){
        echo "<script>alert('Sila upload gambar');</script>";
        exit();
    }

    // IMAGE
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    $gambarBaru = time() . "_" . $gambar;
    $folder = "../uploads/" . $gambarBaru;

    $allowed = ['jpg','jpeg','png','webp'];
    $ext = strtolower(pathinfo($gambarBaru, PATHINFO_EXTENSION));

    if(!in_array($ext, $allowed)){
        echo "<script>alert('Only JPG, PNG, WEBP allowed');</script>";
        exit();
    }

    // MOVE FILE
    if(!move_uploaded_file($tmp, $folder)){
        echo "<script>alert('Upload gagal');</script>";
        exit();
    }

    // INSERT (FIXED 🔥)
    $sql = "INSERT INTO program 
    (NamaProgram, Deskripsi, TarikhProgram, MasaProgram, Lokasi, PautanProgram, IDKategori, IDPenganjur, StatusProgram, TarikhCipta, Gambar)
    VALUES 
    ('$nama', '$deskripsi', '$tarikh', '$masa', '$lokasi', '$pautan', '$idKategori', '$idPenganjur', 'Menunggu', '$tarikhCipta', '$gambarBaru')";

    if($conn->query($sql)) {
        echo "<script>alert('Program berjaya ditambah!'); window.location='dashboard.php';</script>";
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
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #eef2ff, #f8fafc);
    margin: 0;
    padding: 40px;
}

.form-box {
    max-width: 750px;
    margin: auto;
    background: white;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
}

.header h2 {
    margin: 0;
    color: #4f46e5;
}

.header p {
    margin-top: 5px;
    font-size: 13px;
    color: #666;
}

.section {
    margin-top: 25px;
}

.section-title {
    font-size: 14px;
    font-weight: bold;
    color: #374151;
    margin-bottom: 10px;
}

label {
    display: block;
    margin-top: 12px;
    font-size: 13px;
    color: #555;
}

input, textarea, select {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    border-radius: 10px;
    border: 1px solid #ddd;
}

textarea {
    height: 100px;
}

.row {
    display: flex;
    gap: 15px;
}

.upload-box {
    margin-top: 10px;
    border: 2px dashed #c7d2fe;
    padding: 20px;
    text-align: center;
    border-radius: 12px;
    background: #f9fafb;
    cursor: pointer;
}

.upload-box input {
    display: none;
}

.preview {
    width: 100%;
    height: 200px;
    object-fit: cover;
    margin-top: 15px;
    border-radius: 12px;
    display: none;
}

.btn-container {
    margin-top: 30px;
    display: flex;
    gap: 10px;
}

button {
    flex: 2;
    background: #4f46e5;
    color: white;
    padding: 14px;
    border-radius: 10px;
    border: none;
    cursor: pointer;
}

.btn-back {
    flex: 1;
    text-align: center;
    padding: 14px;
    border-radius: 10px;
    background: #e5e7eb;
    text-decoration: none;
    color: #333;
}
</style>
</head>

<body>

<div class="form-box">

    <div class="header">
        <h2>➕ Cipta Program</h2>
        <p>Isi maklumat program dengan lengkap</p>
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
                <input type="date" name="tarikh" required>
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
            📁 Klik untuk upload gambar
            <input type="file" name="gambar" accept="image/*" onchange="previewImage(event)" required>
        </label>

        <img id="preview" class="preview">
    </div>

    <div class="btn-container">
        <a href="dashboard.php" class="btn-back">Batal</a>
        <button type="submit" name="submit">Simpan Program</button>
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