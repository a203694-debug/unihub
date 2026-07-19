<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

$check = $conn->query("
    SELECT StatusKehadiran
    FROM pendaftaran
    WHERE IDPendaftaran='$id'
")->fetch_assoc();

if($check['StatusKehadiran'] != "Hadir"){
    echo "❌ Anda hanya boleh memberi maklum balas jika hadir program.";
    exit();
}

if(isset($_POST['submit'])){

    $feedback =
    mysqli_real_escape_string(
        $conn,
        $_POST['feedback']
    );

    $rating = $_POST['rating'];

    $conn->query("
        UPDATE pendaftaran
        SET
        Feedback='$feedback',
        Rating='$rating'
        WHERE IDPendaftaran='$id'
    ");

    echo "
    <script>
    alert('Maklum Balas berjaya dihantar');
    window.location='my_registration.php';
    </script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>UniHub : Maklum Balas Program</title>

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
        background: #f8fafc; /* Latar belakang cerah premium sepadan dashboard */
        margin: 0;
        padding: 60px 20px;
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
    }

    .container {
        width: 100%;
        max-width: 540px; /* Saiz kotak lebih padat, kemas dan fokus */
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

    .info {
        background: #f0fdf4; /* Warna hijau lembut tanda kejayaan hadir */
        border: 1px solid #bbf7d0;
        padding: 14px 18px;
        border-radius: 12px;
        margin-bottom: 28px;
        color: #166534;
        font-size: 13px;
        line-height: 1.5;
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    .info i {
        font-size: 16px;
        margin-top: 2px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 700;
        font-size: 12.5px;
        color: #334155;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* KEMAS KINI STRUKTUR SELECT DROPDOWN ASAL KAU */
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
        appearance: none; /* Buang arrow asal browser */
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23475569'%3E%3Cpath d='M7 10l5 5 5-5H7z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 16px center;
        background-size: 18px;
    }

    select:focus {
        border-color: #10b981;
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }

    /* KEMAS KINI STRUKTUR TEXTAREA ASAL KAU */
    textarea {
        width: 100%;
        height: 160px;
        padding: 16px;
        border-radius: 14px;
        border: 1px solid #cbd5e1;
        background-color: #f8fafc;
        color: #334155;
        font-size: 14.5px;
        font-weight: 500;
        outline: none;
        resize: none;
        line-height: 1.6;
        transition: all 0.2s ease;
    }

    textarea:focus {
        border-color: #10b981;
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }

    /* BUTANG BARU */
    button {
        width: 100%;
        margin-top: 10px;
        padding: 14px;
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        color: white;
        border: none;
        border-radius: 12px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    button:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
    }

    .back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        margin-top: 24px;
        text-decoration: none;
        color: #64748b;
        font-size: 13.5px;
        font-weight: 600;
        transition: color 0.2s;
        width: 100%;
        justify-content: center;
    }

    .back:hover {
        color: #0f172a;
    }
</style>
</head>
<body>

<div class="container">
    <h2>⭐ Maklum Balas Program</h2>
    
    <div class="info">
        <i class='bx bx-check-circle'></i>
        <span>Terima kasih kerana menghadiri program ini. Sila berikan penilaian dan maklum balas anda.</span>
    </div>

    <form method="POST">
        
        <div class="form-group">
            <label>Penilaian Program</label>
            <select name="rating" required>
                <option value="">Pilih Penilaian</option>
                <option value="5">⭐⭐⭐⭐⭐ (Terbaik)</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>
            </select>
        </div>

        <div class="form-group">
            <label>Maklum Balas</label>
            <textarea
                name="feedback"
                required
                placeholder="Tulis maklum balas anda di sini..."></textarea>
        </div>

        <button type="submit" name="submit">
            🚀 Hantar Maklum Balas
        </button>
    </form>

    <a href="my_registration.php" class="back">
        <i class='bx bx-left-arrow-alt'></i> Kembali ke My Programs
    </a>
</div>

</body>
</html>