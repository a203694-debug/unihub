<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];
if(isset($_POST['submit'])){
    $status = $_POST['hadir'];
    if($status == "Hadir"){
        $conn->query("
            UPDATE pendaftaran
            SET StatusKehadiran='Hadir'
            WHERE IDPendaftaran='$id'
        ");
        header("Location: feedback.php?id=".$id);
        exit();
        }
    else{
        $sebab_select = isset($_POST['sebab']) ? trim($_POST['sebab']) : '';
        $sebab_custom = isset($_POST['sebab_custom']) ? trim($_POST['sebab_custom']) : '';
        
        $sebab = ($sebab_select === 'Lain-lain') ? $sebab_custom : $sebab_select;
        $sebab = mysqli_real_escape_string($conn, $sebab);

        $conn->query("
            UPDATE pendaftaran
            SET StatusKehadiran='Tidak Hadir',
                Feedback='$sebab'
            WHERE IDPendaftaran='$id'
        ");
        header("Location: my_registration.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UniHub : Isi Kehadiran</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

<style>
    * {
        box-sizing: border-box;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    body {
        background: #f8fafc;
        margin: 0;
        padding: 60px 20px;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
    }

    .box {
        width: 100%;
        max-width: 520px;
        background: #ffffff;
        padding: 40px;
        border-radius: 24px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.04);
        border: 1px solid #e2e8f0;
    }

    h2 {
        font-family: 'Playfair Display', serif;
        font-size: 26px;
        font-weight: 700;
        margin-top: 0;
        margin-bottom: 8px;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sub-title {
        font-size: 13.5px;
        color: #64748b;
        margin-bottom: 28px;
        display: block;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        font-size: 13px;
        color: #334155;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    select {
        width: 100%;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        background-color: #f8fafc;
        color: #334155;
        font-size: 14.5px;
        font-weight: 500;
        outline: none;
        transition: all 0.2s ease;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23475569'%3E%3Cpath d='M7 10l5 5 5-5H7z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 18px;
    }

    select:focus, textarea:focus {
        border-color: #1e3a8a;
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.08);
    }

    textarea {
        width: 100%;
        height: 95px;
        padding: 12px 16px;
        border-radius: 12px;
        border: 1px solid #cbd5e1;
        background-color: #f8fafc;
        color: #334155;
        font-size: 14px;
        outline: none;
        resize: none;
        transition: all 0.2s ease;
    }

    button {
        margin-top: 10px;
        width: 100%;
        padding: 14px;
        border: none;
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        color: white;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        box-shadow: 0 4px 12px rgba(30, 58, 138, 0.15);
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    button:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(30, 58, 138, 0.25);
    }

    button:active {
        transform: translateY(0);
    }

    .info-note {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 24px;
        font-size: 12.5px;
        color: #166534;
        display: flex;
        align-items: flex-start;
        gap: 8px;
        line-height: 1.5;
    }

    .info-note i {
        font-size: 16px;
        margin-top: 2px;
    }
</style>
</head>
<body>

<div class="box">
    <h2><i class='bx bx-check-shield' style='color: #1e3a8a;'></i> Pengesahan Kehadiran</h2>
    <span class="sub-title">Sila sahkan kehadiran anda untuk program ini.</span>

    <div class="info-note">
        <i class='bx bx-info-circle'></i>
        <span>Jika anda memilih <b>Hadir</b>, anda akan dibawa ke halaman maklum balas secara automatik selepas ini.</span>
    </div>

    <form method="POST">
        
        <div class="form-group">
            <label>Status Kehadiran</label>
            <select name="hadir" id="hadirSelect" required onchange="toggleReason()">
                <option value="">-- Sila Pilih Status --</option>
                <option value="Hadir">Hadir</option>
                <option value="Tidak Hadir">Tidak Hadir</option>
            </select>
        </div>

        <div id="reasonBox" class="form-group" style="display:none; margin-top:20px;">
            <label>Sebab Tidak Hadir</label>
            <select name="sebab" id="sebabSelect" onchange="toggleCustomReason(this.value)">
                <option value="Menghadiri Kelas">Menghadiri Kelas</option>
                <option value="Masalah Kesihatan">Masalah Kesihatan</option>
                <option value="Masalah Pengangkutan">Masalah Pengangkutan</option>
                <option value="Urusan Keluarga">Urusan Keluarga</option>
                <option value="Sebab Peribadi">Sebab Peribadi</option>
                <option value="Lain-lain">Lain-lain / Others (Sila Nyatakan...)</option>
            </select>
        </div>

        <div id="customReasonBox" class="form-group" style="display:none; margin-top:15px;">
            <label for="sebab_custom">Nyatakan Sebab (Others)</label>
            <textarea name="sebab_custom" id="sebab_custom" placeholder="Sila taip sebab anda di sini..."></textarea>
        </div>

        <button type="submit" name="submit">
            <i class='bx bx-save'></i> Simpan Rekod Kehadiran
        </button>
        
    </form>
</div>

<script>
function toggleReason(){
    let value = document.getElementById('hadirSelect').value;
    let reason = document.getElementById('reasonBox');
    let sebabSelect = document.getElementById('sebabSelect');

    if(value === "Tidak Hadir"){
        reason.style.display = "block";
        toggleCustomReason(sebabSelect ? sebabSelect.value : '');
    } else {
        reason.style.display = "none";
        document.getElementById('customReasonBox').style.display = "none";
    }
}

function toggleCustomReason(val){
    let customBox = document.getElementById('customReasonBox');
    let customInput = document.getElementById('sebab_custom');
    if(val === "Lain-lain"){
        customBox.style.display = "block";
        customInput.setAttribute('required', 'required');
        customInput.focus();
    } else {
        customBox.style.display = "none";
        customInput.removeAttribute('required');
    }
}
</script>

</body>
</html>