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

// Gantikan kod $registerCount asal dengan yang ini:
$registerCount = $conn->query("
    SELECT COUNT(*) as total
    FROM pendaftaran d
    JOIN program p ON d.IDProgram = p.IDProgram
    WHERE d.IDPengguna='{$_SESSION['IDPengguna']}'
")->fetch_assoc()['total'];

// LOGIK REKOMENDASI PINTAR: Analisis minat berdasarkan pendaftaran & simpanan program pelajar ini
$id_pelajar_curr = $_SESSION['IDPengguna'];
$minat_query = $conn->query("
    SELECT p.IDKategori, COUNT(*) as total
    FROM (
        SELECT IDProgram FROM pendaftaran WHERE IDPengguna = '$id_pelajar_curr'
        UNION ALL
        SELECT IDProgram FROM simpan_program WHERE IDPengguna = '$id_pelajar_curr'
    ) act
    JOIN program p ON act.IDProgram = p.IDProgram
    WHERE p.IDKategori IS NOT NULL AND p.IDKategori != ''
    GROUP BY p.IDKategori
    ORDER BY total DESC
");

$minat_categories = [];
if ($minat_query && $minat_query->num_rows > 0) {
    while($mk = $minat_query->fetch_assoc()) {
        $minat_categories[] = $mk['IDKategori'];
    }
}

// Jika pelajar belum mendaftar/menyimpan sebarang program, pilih kategori paling popular secara umum
if (empty($minat_categories)) {
    $pop_cat = $conn->query("
        SELECT IDKategori, COUNT(*) as total
        FROM pendaftaran d
        JOIN program p ON d.IDProgram = p.IDProgram
        WHERE p.IDKategori IS NOT NULL AND p.IDKategori != ''
        GROUP BY p.IDKategori
        ORDER BY total DESC
        LIMIT 2
    ");
    if ($pop_cat && $pop_cat->num_rows > 0) {
        while($mk = $pop_cat->fetch_assoc()) {
            $minat_categories[] = $mk['IDKategori'];
        }
    }
}

// TUKAR DI SINI: Tarik 3 program terbaru untuk slider
$latestProgram = $conn->query("
    SELECT *
    FROM program
    WHERE StatusProgram='Aktif'
    AND TarikhProgram >= CURDATE()
    ORDER BY IDProgram DESC
    LIMIT 3
");

// LOGIK NOTIFIKASI & PERINGATAN PELAJAR
$id_pelajar = $_SESSION['IDPengguna']; 
$notifications = [];

// 1. Program Reminder (Tomorrow)
$esok = date('Y-m-d', strtotime('+1 day'));
$queryEsok = $conn->query("
    SELECT p.IDProgram, p.NamaProgram, p.MasaProgram, p.Lokasi 
    FROM pendaftaran pd
    JOIN program p ON pd.IDProgram = p.IDProgram
    WHERE pd.IDPengguna = '$id_pelajar'
    AND p.TarikhProgram = '$esok'
");
if ($queryEsok) {
    while ($row = $queryEsok->fetch_assoc()) {
        $notifications[] = [
            'icon' => '📅',
            'message' => "Peringatan: Program <strong>" . htmlspecialchars($row['NamaProgram']) . "</strong> esok!",
            'subtext' => "📍 " . htmlspecialchars($row['Lokasi']) . " | ⏰ " . date('h:i A', strtotime($row['MasaProgram'])),
            'link' => "program_detail.php?id=" . $row['IDProgram']
        ];
    }
}

// 2. Attendance/Feedback Reminder (Past/Today programs)
$hariIni = date('Y-m-d');
$queryFeedback = $conn->query("
    SELECT pd.IDPendaftaran, p.NamaProgram 
    FROM pendaftaran pd
    JOIN program p ON pd.IDProgram = p.IDProgram
    WHERE pd.IDPengguna = '$id_pelajar'
    AND pd.StatusKehadiran = 'Belum Isi'
    AND p.TarikhProgram <= '$hariIni'
");
if ($queryFeedback) {
    while ($row = $queryFeedback->fetch_assoc()) {
        $notifications[] = [
            'icon' => '⭐',
            'message' => "Sila Isi Kehadiran & Maklum Balas untuk <strong>" . htmlspecialchars($row['NamaProgram']) . "</strong>.",
            'subtext' => "Klik di sini untuk mendaftar kehadiran.",
            'link' => "attendance.php?id=" . $row['IDPendaftaran']
        ];
    }
}

// 3. Database Notifications
$queryNotif = $conn->query("
    SELECT * FROM notifikasi 
    WHERE IDPengguna = '$id_pelajar' 
    AND StatusPapar != 'Sorok'
    ORDER BY TarikhHantar DESC 
    LIMIT 5
");
if ($queryNotif) {
    while ($row = $queryNotif->fetch_assoc()) {
        $notifications[] = [
            'icon' => '📢',
            'message' => htmlspecialchars($row['Mesej']),
            'subtext' => date('d/m/Y h:i A', strtotime($row['TarikhHantar'])),
            'link' => "read_notif.php?id=" . $row['IDNotifikasi'],
            'unread' => ($row['StatusBaca'] == 'Belum Baca')
        ];
    }
}

$total_notif = count($notifications);
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniHub - Dashboard Pelajar</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <style>
        * {
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            margin: 0;
            background: #f8fafc;
            color: #0f172a;
        }

        /* NAVBAR PREMIUM GRADIENT */
        .navbar {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: white;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.08);
        }

        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .role-badge {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.15);
            color: #fbbf24;
            padding: 3px 10px;
            border-radius: 20px;
            border: 1px solid rgba(251, 191, 36, 0.4);
            margin-left: 8px;
            vertical-align: middle;
            display: inline-block;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 14px;
            position: relative;
        }

        .icon {
            cursor: pointer;
            font-size: 18px;
            background: rgba(255, 255, 255, 0.1);
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s ease;
            position: relative;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .icon:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        .notif-badge {
            position: absolute;
            top: -2px;
            right: -2px;
            background: #ef4444;
            color: white;
            font-size: 10px;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            border: 2px solid #1e3a8a;
        }

        .user-box {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            color: #f1f5f9;
        }

        .nav-btn {
            padding: 8px 14px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }

        .nav-btn.saved { background: #10b981; }
        .nav-btn.saved:hover { background: #059669; }
        .nav-btn.registered { background: #2563eb; }
        .nav-btn.registered:hover { background: #1d4ed8; }

        .logout {
            background: #ef4444;
            padding: 8px 16px;
            border-radius: 10px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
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
            width: 340px;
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
            font-weight: 600;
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

        .notif-item:hover { background: #f1f5f9; }
        .notif-item-link { text-decoration: none; color: inherit; display: block; }

        /* MAIN CONTAINER */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* CAROUSEL CONTROLLER KECIL & KEMAS */
        .carousel-wrapper {
            position: relative;
            margin-bottom: 36px;
            overflow: hidden;
            border-radius: 20px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.1);
        }

        .carousel-container {
            display: flex;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            width: 100%;
        }

        .hero-banner {
            flex: 0 0 100%;
            width: 100%;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            color: white;
            display: flex;
            min-height: 220px; /* Diperkecilkan dari 280px */
            max-height: 240px;
        }

        .hero-text-side {
            flex: 1.3;
            padding: 24px 32px; /* Pad mengecil */
            display: flex;
            flex-direction: column;
            justify-content: center;
            z-index: 2;
        }

        .hero-badge {
            align-self: flex-start;
            background: #f59e0b;
            color: #0f172a;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            color: white;
            margin: 0 0 8px 0;
            font-size: 24px; /* Kecilkan teks banner */
            line-height: 1.2;
        }

        .hero-desc {
            font-size: 13px;
            color: #cbd5e1;
            max-width: 580px;
            line-height: 1.5;
            margin: 0 0 16px 0;
        }

        .hero-action-btn {
            align-self: flex-start;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: white;
            color: #1e3a8a;
            padding: 8px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.2s;
        }

        .hero-action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255,255,255,0.15);
        }

        .hero-image-side {
            flex: 0.7;
            position: relative;
            overflow: hidden;
        }

        .hero-image-side img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-image-side::before {
            content: '';
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(90deg, #1e3a8a 0%, transparent 100%);
            z-index: 1;
        }

        /* BUTANG PREV / NEXT NAVIGASI */
        .carousel-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(4px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            transition: all 0.2s;
            font-size: 18px;
        }

        .carousel-btn:hover {
            background: white;
            color: #0f172a;
        }

        .carousel-btn.prev { left: 16px; }
        .carousel-btn.next { right: 16px; }

        /* DOTS INDICATOR */
        .carousel-dots {
            position: absolute;
            bottom: 12px;
            left: 32px;
            display: flex;
            gap: 6px;
            z-index: 10;
        }

        .dot {
            width: 7px;
            height: 7px;
            background: rgba(255, 255, 255, 0.4);
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.2s;
        }

        .dot.active {
            background: white;
            width: 20px;
            border-radius: 4px;
        }

        @media (max-width: 768px) {
            .hero-banner { flex-direction: column; max-height: none; }
            .hero-image-side { height: 130px; }
            .hero-image-side::before { background: linear-gradient(0deg, #1e3a8a 0%, transparent 100%); }
            .carousel-dots { left: 50%; transform: translateX(-50%); }
        }

        .section-title {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 24px;
        }

        /* FILTERS & SEARCHBAR */
        .search-container {
            display: flex;
            gap: 16px;
            margin-bottom: 36px;
            background: white;
            padding: 16px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
            border: 1px solid #e2e8f0;
            align-items: center;
        }

        .search-box {
            flex: 1;
            position: relative;
            display: flex;
            align-items: center;
        }

        .search-box i {
            position: absolute;
            left: 16px;
            color: #94a3b8;
            font-size: 18px;
        }

        .search-box input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            font-size: 14px;
            color: #0f172a;
            transition: all 0.2s;
        }

        .search-box input:focus {
            outline: none;
            border-color: #2563eb;
            background: white;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
        }

        #kategoriFilter {
            padding: 14px 20px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: white;
            font-size: 14px;
            color: #334155;
            font-weight: 500;
            cursor: pointer;
            min-width: 200px;
        }

        .filter-btn {
            padding: 14px 24px;
            background: white;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            color: #1e3a8a;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .filter-btn:hover {
            border-color: #1e3a8a;
            background: #f0f5ff;
        }

        .filter-btn.active {
            background: #1e3a8a;
            color: white;
            border-color: #1e3a8a;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
        }

        /* GRID CARDS */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 30px;
        }

        .card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03), 0 10px 15px -3px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.08);
            border-color: #cbd5e1;
        }

        .card .img-wrapper {
            width: 100%;
            height: 190px;
            overflow: hidden;
            background: #f1f5f9;
            position: relative;
        }

        .card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .card:hover img { transform: scale(1.05); }

        .status-badge {
            position: absolute;
            top: 14px;
            left: 14px;
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 30px;
            display: flex;
            align-items: center;
            gap: 4px;
            text-transform: uppercase;
        }

        .card-content {
            padding: 24px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .card h3 {
            font-family: 'Playfair Display', serif;
            margin: 0 0 12px 0;
            font-size: 19px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.4;
        }

        .meta {
            font-size: 12.5px;
            color: #64748b;
            margin-bottom: 14px;
            line-height: 1.6;
            font-weight: 500;
        }

        .meta div {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 4px;
        }

        .meta i { color: #475569; font-size: 15px; }

        .desc {
            font-size: 13px;
            color: #475569;
            line-height: 1.6;
            height: 62px;
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            margin-bottom: 20px;
        }

        .card-actions {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-top: auto;
        }

        .btn-main {
            display: block;
            padding: 12px;
            background: #1e3a8a;
            color: white;
            text-align: center;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-main:hover {
            background: #1d4ed8;
            box-shadow: 0 4px 12px rgba(30, 58, 138, 0.2);
        }

        .btn-secondary {
            display: block;
            padding: 11px;
            background: #ffffff;
            color: #10b981;
            text-align: center;
            border-radius: 10px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
            border: 1px solid #10b981;
        }

        .btn-secondary:hover { background: #ecfdf5; }

        /* CHATBOT */
        .bot-btn {
            position: fixed;
            bottom: 24px;
            right: 24px;
            background: #1e3a8a;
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

        .bot-btn:hover { transform: scale(1.1); background: #1d4ed8; }

        .chat-container {
            display: none;
            position: fixed;
            top: calc(50vh - 340px); 
            left: calc(50vw - 325px);
            width: 650px;       
            height: 680px;      
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(12px);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(15, 23, 42, 0.3);
            border: 1px solid rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .chat-header {
            background: #1e3a8a;
            color: white;
            padding: 20px 24px;
            font-weight: 600;
            font-size: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .chat-body {
            height: 500px;          
            overflow-y: auto;
            padding: 24px;
            background: #f8fafc;
            scroll-behavior: smooth;
        }

        .bot-message, .user-message {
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

        .chat-chip {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            padding: 4px 10px;
            border-radius: 14px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: inline-block;
        }

        .chat-chip:hover {
            background: #1d4ed8;
            color: #ffffff;
            border-color: #1d4ed8;
        }

        .user-message {
            background: #1e3a8a;
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 4px;
        }

        .chat-footer {
            display: flex;
            gap: 12px;
            padding: 14px 20px;
            margin: 0 16px 16px 16px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;       
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
        }

        .chat-footer input {
            flex: 1;
            padding: 10px 14px;
            border: none;            
            background: transparent;  
            font-size: 14px;
            color: #1e293b;
        }

        .chat-footer input:focus { outline: none; }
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
        .chat-footer button:hover { background: #1d4ed8; }
    </style>
</head>

<body>

<div class="navbar">
    <div class="brand">🎓 UniHub <span class="role-badge">Pelajar</span></div>

    <div class="nav-right">
        <div class="icon" onclick="toggleNotif()">
            🔔
            <?php if ($total_notif > 0) { ?>
                <span class="notif-badge"><?php echo $total_notif; ?></span>
            <?php } ?>
        </div>

        <div class="notif-box" id="notifBox">
            <div class="notif-header" style="display: flex; justify-content: space-between; align-items: center;">
                <span>Notifikasi</span>
                <div style="display: flex; gap: 8px; align-items: center;">
                    <?php if ($total_notif > 0) { ?>
                        <span style="background: #e0f2fe; color: #0369a1; font-size: 11px; padding: 2px 8px; border-radius: 20px; font-weight: 600;">
                            <?php echo $total_notif; ?> Baru
                        </span>
                        <a href="clear_notif.php" style="font-size: 11px; color: #ef4444; text-decoration: none; font-weight: 600;" onclick="return confirm('Padam semua notifikasi?')">
                            🗑️ Buang Semua
                        </a>
                    <?php } ?>
                </div>
            </div>
            <?php
            if($total_notif > 0) {
                foreach($notifications as $n) {
                    $isUnread = isset($n['unread']) && $n['unread'];
                    $bgStyle = $isUnread ? "background: #eff6ff; font-weight: 600; color: #1e40af;" : "";

                    echo "<a href='" . $n['link'] . "' class='notif-item-link'>";
                    echo "<div class='notif-item' style='display: flex; align-items: flex-start; gap: 10px; " . $bgStyle . "'>";
                    echo "<span style='font-size: 16px;'>" . $n['icon'] . "</span>";
                    echo "<div>";
                    echo "<div>" . $n['message'] . "</div>";
                    echo "<div style='font-size: 11px; color: #94a3b8; margin-top: 4px;'>" . $n['subtext'] . "</div>";
                    echo "</div>";
                    echo "</div>";
                    echo "</a>";
                }
            } else {
                echo "<div class='notif-item' style='text-align: center; color: #94a3b8; padding: 20px;'>📢 Tiada notifikasi baru</div>";
            }
            ?>
        </div>

        <div class="user-box">
            <i class='bx bx-user-circle' style='vertical-align: middle; font-size: 16px; margin-right: 4px;'></i>
            <?php echo htmlspecialchars($_SESSION['nama']); ?>
        </div>

        <a href="saved_program.php" class="nav-btn saved">
            <i class='bx bx-folder'></i> Disimpan (<?php echo $savedCount; ?>)
        </a>

        <a href="my_registration.php" class="nav-btn registered">
            <i class='bx bx-spreadsheet'></i> Program Didaftar (<?php echo $registerCount; ?>)
        </a>

        <a href="../logout.php" class="logout">Log Keluar</a>
    </div>
</div>

<div class="container">

    <?php if($latestProgram->num_rows > 0) { ?>
    <div class="carousel-wrapper">
        <button class="carousel-btn prev" onclick="moveSlide(-1)">❮</button>
        <button class="carousel-btn next" onclick="moveSlide(1)">❯</button>
        
        <div class="carousel-container" id="carouselContainer">
            <?php while($latest = $latestProgram->fetch_assoc()) { ?>
            <div class="hero-banner">
                <div class="hero-text-side">
                    <div class="hero-badge">🔥 PROGRAM TERBARU</div>
                    <h2 class="hero-title"><?php echo htmlspecialchars($latest['NamaProgram']); ?></h2>
                    <p class="hero-desc"><?php echo htmlspecialchars(substr($latest['Deskripsi'], 0, 120)); ?>...</p>
                    <a href="program_detail.php?id=<?php echo $latest['IDProgram']; ?>" class="hero-action-btn">
                        Lihat Program Impian <i class='bx bx-right-arrow-alt'></i>
                    </a>
                </div>
                <div class="hero-image-side">
                    <img src="../uploads/<?php echo $latest['Gambar']; ?>" alt="Imej Hero">
                </div>
            </div>
            <?php } ?>
        </div>

        <div class="carousel-dots" id="carouselDots"></div>
    </div>
    <?php } ?>

    <h2 class="section-title">📢 Terokai Program</h2>

    <div class="search-container">
        <div class="search-box">
            <i class='bx bx-search'></i>
            <input type="text" id="search" placeholder="Cari program impian anda di sini...">
        </div>

        <select id="kategoriFilter" onchange="filterPrograms()">
            <option value="">Semua Kategori</option>
            <?php
            $kategoriList = $conn->query("SELECT * FROM kategori_program");
            while($k = $kategoriList->fetch_assoc()){
            ?>
                <option value="<?php echo $k['IDKategori']; ?>">
                    <?php echo htmlspecialchars($k['NamaKategori']); ?>
                </option>
            <?php } ?>
        </select>

        <button class="filter-btn" id="recommendBtn" onclick="toggleRecommend()">
            ✨ Disyorkan Untuk Anda
        </button>
    </div>

    <div class="grid" id="programList">
    <?php
    $result = $conn->query("
        SELECT *
        FROM program
        WHERE StatusProgram='Aktif'
        AND TarikhProgram >= CURDATE()
        ORDER BY TarikhProgram ASC
    ");

    while($row = $result->fetch_assoc()) {
        $is_recommended = (!empty($row['IDKategori']) && in_array($row['IDKategori'], $minat_categories)) ? 'yes' : 'no';
    ?>
    <div class="card" data-kategori="<?php echo $row['IDKategori']; ?>" data-recommended="<?php echo $is_recommended; ?>">
        <div class="img-wrapper">
            <img src="../uploads/<?php echo $row['Gambar']; ?>" alt="Gambar Program">
            <div class="status-badge">
                <span style="color:#22c55e; font-size:12px;">●</span> Aktif
            </div>
            <?php if($is_recommended === 'yes') { ?>
                <div class="rec-tag" style="display:none; position:absolute; top:14px; right:14px; background:#f59e0b; color:#ffffff; font-size:11px; font-weight:700; padding:4px 10px; border-radius:30px; align-items:center; gap:4px; box-shadow:0 2px 8px rgba(245,158,11,0.4); z-index:2;">
                    ✨ Disyorkan
                </div>
            <?php } ?>
        </div>

        <div class="card-content">
            <h3><?php echo htmlspecialchars($row['NamaProgram']); ?></h3>

            <div class="meta">
                <div><i class='bx bx-calendar'></i> <?php echo htmlspecialchars($row['TarikhProgram']); ?></div>
                <div><i class='bx bx-map'></i> <?php echo htmlspecialchars($row['Lokasi']); ?></div>
            </div>

            <div class="desc">
                <?php echo htmlspecialchars($row['Deskripsi']); ?>
            </div>

            <div class="card-actions">
                <a href="program_detail.php?id=<?php echo $row['IDProgram']; ?>" class="btn-main">
                    Lihat Butiran
                </a>
                <a href="save_program.php?id=<?php echo $row['IDProgram']; ?>" class="btn-secondary">
                    💾 Simpan Program
                </a>
            </div>
        </div>
    </div>
    <?php } ?>
    </div>

</div>

<div class="bot-btn" onclick="toggleBot()">🤖</div>

<div class="chat-container" id="chatBox">
    <div class="chat-header">
        <span>🤖 Chatbot UniHub </span>
        <i class='bx bx-x' style='cursor:pointer; font-size:24px;' onclick="toggleBot()"></i>
    </div>
    <div class="chat-body" id="chatBody">
        <div class="bot-message">
            👋 <b>Hai!</b> Saya <b> Pembantu UniHub </b> 🤖<br>Sila pilih soalan atau taip apa-apa soalan di bawah:
            <div style="display: flex; flex-wrap: wrap; gap: 6px; margin-top: 10px;">
                <span class="chat-chip" onclick="sendQuickMessage('Program aktif')">📢 Program Aktif</span>
                <span class="chat-chip" onclick="sendQuickMessage('Program hari ini')">📅 Hari Ini</span>
                <span class="chat-chip" onclick="sendQuickMessage('Program minggu ini')">🗓️ Minggu Ini</span>
                <span class="chat-chip" onclick="sendQuickMessage('Program popular')">🔥 Popular</span>
                <span class="chat-chip" onclick="sendQuickMessage('Program saya')">✅ Program Saya</span>
                <span class="chat-chip" onclick="sendQuickMessage('Panduan FAQ')">💡 Panduan</span>
            </div>
        </div>
    </div>
    <div class="chat-footer">
        <input type="text" id="userMessage" placeholder="Taip soalan (contoh: sukan, tarikh, dll)..." onkeydown="if(event.key === 'Enter') sendMessage()">
        <button onclick="sendMessage()">Hantar</button>
    </div>
</div>

<script>
// LOGIK CAROUSEL SLIDER MALAR SEGAR
let currentSlide = 0;
const slides = document.querySelectorAll('.carousel-container .hero-banner');
const totalSlides = slides.length;
const container = document.getElementById('carouselContainer');
const dotsContainer = document.getElementById('carouselDots');

if(totalSlides > 0) {
    for (let i = 0; i < totalSlides; i++) {
        const dot = document.createElement('div');
        dot.classList.add('dot');
        if(i === 0) dot.classList.add('active');
        dot.addEventListener('click', () => goToSlide(i));
        dotsContainer.appendChild(dot);
    }
}

function updateSlider() {
    container.style.transform = `translateX(-${currentSlide * 100}%)`;
    const dots = document.querySelectorAll('.carousel-dots .dot');
    dots.forEach((dot, index) => {
        if(index === currentSlide) dot.classList.add('active');
        else dot.classList.remove('active');
    });
}

function moveSlide(direction) {
    currentSlide += direction;
    if (currentSlide >= totalSlides) currentSlide = 0;
    if (currentSlide < 0) currentSlide = totalSlides - 1;
    updateSlider();
}

function goToSlide(index) {
    currentSlide = index;
    updateSlider();
}

// Auto pusing setiap 5 saat
let autoSlide = setInterval(() => moveSlide(1), 5000);

document.querySelector('.carousel-wrapper').addEventListener('mouseenter', () => clearInterval(autoSlide));
document.querySelector('.carousel-wrapper').addEventListener('mouseleave', () => {
    autoSlide = setInterval(() => moveSlide(1), 5000);
});

let showOnlyRecommended = false;

function toggleRecommend() {
    let btn = document.getElementById('recommendBtn');
    showOnlyRecommended = !showOnlyRecommended;
    
    let recBadgeElements = document.querySelectorAll('.rec-tag');
    
    if(showOnlyRecommended) {
        btn.classList.add('active');
        btn.innerHTML = "✨ Disyorkan Untuk Anda (Aktif)";
        recBadgeElements.forEach(el => el.style.display = "flex");
    } else {
        btn.classList.remove('active');
        btn.innerHTML = "✨ Disyorkan Untuk Anda";
        recBadgeElements.forEach(el => el.style.display = "none");
    }
    filterPrograms();
}

function filterPrograms() {
    let searchInput = document.getElementById('search').value.toLowerCase();
    let kategori = document.getElementById('kategoriFilter').value;
    let cards = document.querySelectorAll('.card');
    let visibleCount = 0;

    cards.forEach(card => {
        let text = card.innerText.toLowerCase();
        let isRecData = card.getAttribute('data-recommended');
        let cardKategori = card.getAttribute('data-kategori');
        let kategoriMatch = kategori === "" || cardKategori === kategori;
        
        let matchesSearch = text.includes(searchInput);
        let matchesRecommend = !showOnlyRecommended || (showOnlyRecommended && isRecData === 'yes');
        
        if(matchesSearch && matchesRecommend && kategoriMatch) {
            card.style.display = "flex"; 
            visibleCount++;
        } else {
            card.style.display = "none";
        }
    });

    let noResultsEl = document.getElementById('noResultsMsg');
    if (visibleCount === 0) {
        if (!noResultsEl) {
            noResultsEl = document.createElement('div');
            noResultsEl.id = 'noResultsMsg';
            noResultsEl.style.cssText = 'grid-column: 1/-1; text-align: center; color: #64748b; padding: 40px 20px; font-size: 14px; background: white; border-radius: 16px; border: 1px dashed #cbd5e1;';
            document.getElementById('programList').appendChild(noResultsEl);
        }
        noResultsEl.style.display = 'block';
        noResultsEl.innerHTML = showOnlyRecommended 
            ? '✨ Tiada program disyorkan dijumpai buat masa ini berdasarkan kriteria carian anda.'
            : '🔍 Tiada program dijumpai.';
    } else if (noResultsEl) {
        noResultsEl.style.display = 'none';
    }
}

document.getElementById('search').addEventListener('keyup', filterPrograms);

function toggleNotif() {
    let box = document.getElementById("notifBox");
    box.style.display = (box.style.display === "block") ? "none" : "block";
}

function toggleBot(){
    let box = document.getElementById("chatBox");
    box.style.display = (box.style.display === "block") ? "none" : "block";
}

function sendQuickMessage(text) {
    document.getElementById("userMessage").value = text;
    sendMessage();
}

function sendMessage(){
    let inputEl = document.getElementById("userMessage");
    let msg = inputEl.value;
    if(msg.trim() === "") return;

    let chatBody = document.getElementById("chatBody");
    chatBody.innerHTML += "<div class='user-message'>" + htmlEscape(msg) + "</div>";
    inputEl.value = "";
    chatBody.scrollTop = chatBody.scrollHeight;

    let loadingId = "loading_" + Date.now();
    chatBody.innerHTML += "<div class='bot-message' id='" + loadingId + "'><i>🤖 Sedang menaip...</i></div>";
    chatBody.scrollTop = chatBody.scrollHeight;

    fetch("chatbot_process.php", {
        method: "POST",
        headers: {'Content-Type':'application/x-www-form-urlencoded'},
        body: "message=" + encodeURIComponent(msg)
    })
    .then(res => res.text())
    .then(data => {
        let loadingEl = document.getElementById(loadingId);
        if (loadingEl) loadingEl.remove();

        chatBody.innerHTML += "<div class='bot-message'>" + data + "</div>";
        chatBody.scrollTop = chatBody.scrollHeight;
    })
    .catch(err => {
        let loadingEl = document.getElementById(loadingId);
        if (loadingEl) loadingEl.remove();
        chatBody.innerHTML += "<div class='bot-message'>⚠️ Maaf, terdapat ralat rangkaian. Sila cuba lagi.</div>";
    });
}

function htmlEscape(str) {
    return str.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
}
</script>

</body>
</html>