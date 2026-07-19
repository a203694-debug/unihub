<?php
session_start();
include '../config/db.php';

// CHECK LOGIN
if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Penganjur") {
    header("Location: ../login.php");
    exit();
}

// GET DATA (for display)
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    $idPenganjur = $_SESSION['IDPengguna'];

    $result = $conn->query("SELECT * FROM program WHERE IDProgram='$id' AND IDPenganjur='$idPenganjur'");
    $data = $result->fetch_assoc();
}

// UPDATE DATA
if(isset($_POST['update'])) {

    $id = $_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $tarikh = $_POST['tarikh'];
    $masa = $_POST['masa'];
    $lokasi = mysqli_real_escape_string($conn, $_POST['lokasi']);
    $pautan = mysqli_real_escape_string($conn, $_POST['pautan']);
    $kategori = $_POST['id_kategori'];
    
    // 🔥 VALIDASI TARIKH (BACKEND): Sekat tarikh sebelum hari ini secara real-time
    $hariIni = date("Y-m-d");
    if ($tarikh < $hariIni) {
        echo "<script>alert('Ralat: Tarikh program tidak boleh bertarikh sebelum hari ini!'); window.history.back();</script>";
        exit();
    }

    // Set nama gambar asal sebagai default (kalau user tak tukar gambar)
    $gambarBaru = $data['Gambar']; 

    // 🔥 PENGURUSAN GAMBAR BARU (JIKA DIUPLOAD)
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
            echo "<script>alert('Gagal memuat naik gambar baru');</script>";
            exit();
        }
    }

    // UPDATE DATABASE (Sekarang termasuk kolum Gambar)
    $sql = "UPDATE program SET
        NamaProgram='$nama',
        Deskripsi='$deskripsi',
        TarikhProgram='$tarikh',
        MasaProgram='$masa',
        Lokasi='$lokasi',
        PautanProgram='$pautan',
        IDKategori='$kategori',
        Gambar='$gambarBaru',
        StatusProgram='Menunggu'
        WHERE IDProgram='$id'
    ";

    if($conn->query($sql)) {
        echo "<script>alert('Program berjaya dikemaskini dan dihantar semula untuk semakan!'); window.location='dashboard.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Edit Program | UniHub</title>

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
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        /* TAJUK MENGGUNAKAN TIMES NEW ROMAN JALUR SERIF ELEGAN */
        h2 { 
            margin: 0 0 25px 0; 
            color: #10224d; 
            font-family: 'Times New Roman', Times, serif !important; 
            font-size: 30px;
            font-weight: 700;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }

        label { display: block; margin-top: 14px; font-size: 13px; font-weight: 600; color: #475569; }

        input, textarea, select {
            width: 100%;
            padding: 11px 14px;
            margin-top: 6px;
            margin-bottom: 5px;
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

        /* REKAAN BOX MUAT NAIK POSTER YANG KEMAS */
        .upload-box { 
            margin-top: 8px; 
            border: 2px dashed #cbd5e1; 
            padding: 20px; 
            text-align: center; 
            border-radius: 8px; 
            background: #f8fafc; 
            cursor: pointer; 
            display: block; 
            font-size: 13px;
            color: #64748b;
            font-weight: 600;
            transition: background 0.2s, border-color 0.2s;
        }
        .upload-box:hover { background: #f1f5f9; border-color: #10224d; color: #10224d; }
        .upload-box input { display: none; }
        
        .preview { 
            width: 100%; 
            height: 220px; 
            object-fit: cover; 
            margin-top: 8px; 
            margin-bottom: 8px; 
            border-radius: 8px; 
            border: 1px solid #e2e8f0;
        }

        /* BAHAGIAN BUTANG KAWALAN */
        .btn-container {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        button {
            flex: 2;
            background: #10224d;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: background 0.2s;
        }
        button:hover { background: #1a357a; }

        .btn-back {
            flex: 1;
            text-align: center;
            padding: 12px;
            border-radius: 8px;
            background: #ffffff;
            text-decoration: none;
            color: #333333;
            font-weight: 600;
            font-size: 14px;
            border: 1px solid #cbd5e1;
            box-sizing: border-box;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
            transition: background 0.2s;
        }
        .btn-back:hover { background: #f4f6f9; }
    </style>
</head>

<body>

<div class="form-box">
    <h2>Edit Program</h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $data['IDProgram']; ?>">

        <label>Nama Program</label>
        <input type="text" name="nama" value="<?php echo $data['NamaProgram']; ?>" required>

        <label>Kategori</label>
        <select name="id_kategori" required>
            <?php
            $cat = $conn->query("SELECT * FROM kategori_program");
            while($k = $cat->fetch_assoc()) {
                $selected = ($k['IDKategori'] == $data['IDKategori']) ? "selected" : "";
                echo "<option value='{$k['IDKategori']}' $selected>{$k['NamaKategori']}</option>";
            }
            ?>
        </select>

        <label>Deskripsi</label>
        <textarea name="deskripsi" required><?php echo $data['Deskripsi']; ?></textarea>

        <label>Tarikh</label>
        <input type="date" name="tarikh" value="<?php echo $data['TarikhProgram']; ?>" min="<?php echo date('Y-m-d'); ?>" required>

        <label>Masa</label>
        <input type="time" name="masa" value="<?php echo $data['MasaProgram']; ?>" required>

        <label>Lokasi</label>
        <input type="text" name="lokasi" value="<?php echo $data['Lokasi']; ?>" required>

        <label>Pautan</label>
        <input type="url" name="pautan" value="<?php echo $data['PautanProgram']; ?>">

        <label>Poster Program</label>
        <?php if(!empty($data['Gambar'])) { ?>
            <p style="margin: 5px 0; font-size: 12px; color: #64748b;">Poster sedia ada:</p>
            <img id="preview" class="preview" src="../uploads/<?php echo $data['Gambar']; ?>">
        <?php } else { ?>
            <img id="preview" class="preview" style="display:none;">
        <?php } ?>

        <label class="upload-box">
            📁 Klik untuk tukar gambar baru (Biarkan kosong jika tiada perubahan)
            <input type="file" name="gambar" accept="image/*" onchange="previewImage(event)">
        </label>

        <div class="btn-container">
            <a href="dashboard.php" class="btn-back">Batal</a>
            <button type="submit" name="update">Update Program</button>
        </div>
    </form>
</div>

<script>
// Fungsi preview gambar real-time jika penganjur pilih gambar baru
function previewImage(event){
    let img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = "block";
}
</script>
</body>
</html>