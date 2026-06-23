<?php
session_start();
include '../config/db.php';

// Security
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
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $tarikh = $_POST['tarikh'];
    $masa = $_POST['masa'];
    $lokasi = $_POST['lokasi'];
    $pautan = $_POST['pautan'];
    $kategori = $_POST['id_kategori'];

    $sql = "UPDATE program SET
        NamaProgram='$nama',
        Deskripsi='$deskripsi',
        TarikhProgram='$tarikh',
        MasaProgram='$masa',
        Lokasi='$lokasi',
        PautanProgram='$pautan',
        IDKategori='$kategori',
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
<html>
<head>
    <title>Edit Program</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 30px;
        }

        .form-box {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            background: #4f46e5;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>

<body>

<div class="form-box">
    <h2>Edit Program</h2>

    <form method="POST">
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
        <textarea name="deskripsi"><?php echo $data['Deskripsi']; ?></textarea>

        <label>Tarikh</label>
        <input type="date" name="tarikh" value="<?php echo $data['TarikhProgram']; ?>" required>

        <label>Masa</label>
        <input type="time" name="masa" value="<?php echo $data['MasaProgram']; ?>" required>

        <label>Lokasi</label>
        <input type="text" name="lokasi" value="<?php echo $data['Lokasi']; ?>" required>

        <label>Pautan</label>
        <input type="text" name="pautan" value="<?php echo $data['PautanProgram']; ?>">

        <button type="submit" name="update">Update Program</button>
    </form>
</div>

</body>
</html>