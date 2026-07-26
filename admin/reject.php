<?php
include '../config/db.php';

$id = $_GET['id'];

if(isset($_POST['submit'])){

    $sebab_select = isset($_POST['sebab_select']) ? trim($_POST['sebab_select']) : '';
    $sebab_custom = isset($_POST['sebab_custom']) ? trim($_POST['sebab_custom']) : '';

    $sebab = ($sebab_select === 'Lain-lain') ? $sebab_custom : $sebab_select;

    if(empty($sebab)){
        echo "<script>alert('Sebab wajib isi');</script>";
        exit();
    }

    $sebab = mysqli_real_escape_string($conn, $sebab);

    // UPDATE STATUS
    $conn->query("
        UPDATE program 
        SET StatusProgram='Ditolak', SebabDitolak='$sebab' 
        WHERE IDProgram='$id'
    ");

    // GET DATA
    $data = $conn->query("
        SELECT IDPenganjur, NamaProgram 
        FROM program 
        WHERE IDProgram='$id'
    ")->fetch_assoc();

    if(!$data){
        die("Program tak jumpa");
    }

    $user = $data['IDPenganjur'];
    $namaProgram = $data['NamaProgram'];

    // MESSAGE
    $msg = "❌ Program \"$namaProgram\" telah DITOLAK oleh Pentadbir. Sebab: $sebab";
    $msg = mysqli_real_escape_string($conn, $msg);

    $idNotif = uniqid("NTF");

    if(!$conn->query("
        INSERT INTO notifikasi (IDNotifikasi, IDPengguna, Mesej, StatusBaca, TarikhHantar) 
        VALUES ('$idNotif', '$user', '$msg', 'Belum Baca', NOW())
    ")){
        die("Error notif: " . $conn->error);
    }

    header("Location: dashboard.php");
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Tolak Program | UniHub</title>

<style>
/* SELARASKAN FONT ASAS SANS-SERIF UNTUK ELEMEN BIASA */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
}

body {
    background: #f4f6f9;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
    color: #333333;
}

/* CONTAINER KAD BORANG */
.container {
    width: 100%;
    max-width: 500px;
    background: white;
    padding: 40px;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.04);
    border: 1px solid #e2e8f0;
}

/* LENCANA IKON ATAS */
.icon {
    width: 65px;
    height: 65px;
    margin: 0 auto 20px auto;
    border-radius: 50%;
    background: #fee2e2;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
}

/* TAJUK MENGGUNAKAN TIMES NEW ROMAN JALUR SERIF ELEGAN */
h2 {
    text-align: center;
    color: #10224d;
    font-family: 'Times New Roman', Times, serif !important;
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 6px;
}

p {
    text-align: center;
    color: #64748b;
    font-size: 14px;
    margin-bottom: 30px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #475569;
    font-size: 14px;
}

/* REKAAN ELEMEN DROPDOWN PILIHAN */
select {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 14px;
    background-color: white;
    color: #333333;
    cursor: pointer;
    margin-bottom: 15px;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

select:focus {
    border-color: #ef4444;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}

/* REKAAN KOTAK TEKS NYATAKAN SEBAB */
textarea {
    width: 100%;
    height: 120px;
    padding: 12px 16px;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    resize: none;
    font-size: 14px;
    color: #333333;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
}

textarea:focus {
    border-color: #ef4444;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
}

/* STRUKTUR BUTANG SEJAJAR */
.actions {
    display: flex;
    gap: 12px;
    margin-top: 25px;
}

.btn {
    flex: 1;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-weight: 700;
    cursor: pointer;
    font-size: 14px;
    text-align: center;
    transition: background 0.2s, opacity 0.2s;
}

.cancel {
    background: #ffffff;
    color: #475569;
    border: 1px solid #cbd5e1;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
}

.cancel:hover {
    background: #f8fafc;
}

.reject {
    background: #ef4444;
    color: white;
}

.reject:hover {
    background: #dc2626;
}
</style>
</head>

<body>

<div class="container">

    <div class="icon">❌</div>

    <h2>Tolak Program</h2>
    <p>Nyatakan sebab program ini ditolak</p>

    <form method="POST">

        <label for="sebab_select">Sebab Penolakan</label>
        <select name="sebab_select" id="sebab_select" required onchange="toggleCustomInput(this.value)">
            <option value="" disabled selected>-- Pilih Sebab Penolakan --</option>
            <option value="Maklumat Tidak Lengkap / Tak Cukup">Maklumat Tidak Lengkap / Tak Cukup</option>
            <option value="Kandungan Tidak Sesuai">Kandungan Tidak Sesuai / Tak Appropriate</option>
            <option value="Bertentangan dengan Polisi Universiti">Bertentangan dengan Polisi Universiti</option>
            <option value="Pertindihan Tarikh atau Lokasi">Pertindihan Tarikh atau Lokasi</option>
            <option value="Tiada Kebenaran / Dokumen Sokongan">Tiada Kebenaran / Dokumen Sokongan</option>
            <option value="Lain-lain">Lain-lain (Sila Nyatakan...)</option>
        </select>

        <div id="custom_sebab_container" style="display: none; margin-top: 15px; margin-bottom: 15px;">
            <label for="sebab_custom">Sila Nyatakan Sebab</label>
            <textarea name="sebab_custom" id="sebab_custom" placeholder="Sila taip sebab penolakan di sini..."></textarea>
        </div>

        <div class="actions">
            <a href="dashboard.php" class="btn cancel">Batal</a>
            <button type="submit" name="submit" class="btn reject">
                Hantar Penolakan
            </button>
        </div>

    </form>

    <script>
    function toggleCustomInput(value) {
        const container = document.getElementById('custom_sebab_container');
        const textarea = document.getElementById('sebab_custom');
        if (value === 'Lain-lain') {
            container.style.display = 'block';
            textarea.setAttribute('required', 'required');
            textarea.focus();
        } else {
            container.style.display = 'none';
            textarea.removeAttribute('required');
        }
    }
    </script>

</div>

</body>
</html>