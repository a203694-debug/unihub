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
    $msg = "❌ Program \"$namaProgram\" ditolak. Sebab: $sebab";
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
<html>
<head>
<title>Tolak Program</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background:#f8fafc;
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:100vh;
}

.container{
    width:500px;
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 12px 25px rgba(0,0,0,0.08);
}

.icon{
    width:70px;
    height:70px;
    margin:auto;
    border-radius:20px;
    background:#fee2e2;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:34px;
    margin-bottom:20px;
}

h2{
    text-align:center;
    color:#1e293b;
    margin-bottom:10px;
}

p{
    text-align:center;
    color:#64748b;
    margin-bottom:25px;
}

label{
    display:block;
    margin-bottom:10px;
    font-weight:600;
    color:#334155;
}

select{
    width:100%;
    padding:14px;
    border:1px solid #cbd5e1;
    border-radius:14px;
    font-size:14px;
    background-color: white;
    cursor: pointer;
    margin-bottom: 15px;
    outline: none;
    transition: border-color 0.3s;
}

select:focus{
    border-color:#ef4444;
}

textarea{
    width:100%;
    height:130px;
    padding:14px;
    border:1px solid #cbd5e1;
    border-radius:14px;
    resize:none;
    font-size:14px;
}

textarea:focus{
    outline:none;
    border-color:#ef4444;
}

.actions{
    display:flex;
    gap:12px;
    margin-top:20px;
}

.btn{
    flex:1;
    padding:14px;
    border:none;
    border-radius:14px;
    font-weight:600;
    cursor:pointer;
    font-size:15px;
    transition:0.3s;
}

.cancel{
    background:#e2e8f0;
    color:#334155;
    text-decoration:none;
    text-align:center;
    line-height:18px;
}

.reject{
    background:#ef4444;
    color:white;
}

.reject:hover{
    background:#dc2626;
}

.cancel:hover{
    background:#cbd5e1;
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
            <option value="Kandungan Tidak Sesuai / Tak Appropriate">Kandungan Tidak Sesuai / Tak Appropriate</option>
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
</html>s