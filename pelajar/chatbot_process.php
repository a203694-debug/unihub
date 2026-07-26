<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna'])){
    exit("Session Expired");
}

$userId = $_SESSION['IDPengguna'];
$message = strtolower(trim(isset($_POST['message']) ? $_POST['message'] : ''));

if(empty($message)){
    exit("Sila masukkan mesej.");
}

$response = "";

// Helper function to format program list with clickable links
function formatProgramList($result, $title, $emptyText = "Tiada program dijumpai.") {
    if (!$result || $result->num_rows == 0) {
        return "<b>" . $title . "</b><br>───────────────────<br><i>" . $emptyText . "</i>";
    }
    
    $html = "<b>" . $title . "</b><br>───────────────────<br>";
    $count = 1;
    while($r = $result->fetch_assoc()) {
        $tarikh = date('d/m/Y', strtotime($r['TarikhProgram']));
        $lokasi = htmlspecialchars(isset($r['Lokasi']) ? $r['Lokasi'] : 'Kampus');
        $nama = htmlspecialchars($r['NamaProgram']);
        $id = $r['IDProgram'];
        
        $html .= "<b>" . $count . ". " . $nama . "</b><br>";
        $html .= "📍 " . $lokasi . " | 📅 " . $tarikh . "<br>";
        $html .= "<a href='program_detail.php?id=" . $id . "' style='color: #2563eb; text-decoration: underline; font-weight: 600; font-size: 12px;'>Lihat Butiran ➔</a><br><br>";
        $count++;
    }
    return $html;
}

/* ==========================
   1. GREETING & HELP
========================== */
if(
    strpos($message,'hi') !== false ||
    strpos($message,'hai') !== false ||
    strpos($message,'hello') !== false ||
    strpos($message,'salam') !== false ||
    strpos($message,'assalamualaikum') !== false ||
    strpos($message,'bantuan') !== false ||
    strpos($message,'help') !== false
){
    $namaUser = htmlspecialchars($_SESSION['nama']);
    $response = "👋 <b>Hai " . $namaUser . "!</b><br><br>" .
                "Saya <b>UniHub Assistant</b> 🤖. Ada apa yang boleh saya bantu hari ini?<br><br>" .
                "<b>Antara perkara yang anda boleh tanya:</b><br>" .
                "• 📢 <i>Program aktif</i><br>" .
                "• 📅 <i>Program hari ini</i><br>" .
                "• 🗓️ <i>Program minggu ini</i><br>" .
                "• 🔥 <i>Program popular</i><br>" .
                "• ✅ <i>Program saya daftar</i><br>" .
                "• 💾 <i>Program simpanan</i><br>" .
                "• 🔍 <i>Cari [nama program / lokasi / kategori]</i><br><br>" .
                "Klik atau taip soalan anda di bawah! 😊";
}

/* ==========================
   2. PROGRAM HARI INI
========================== */
elseif(
    strpos($message,'hari ini') !== false ||
    strpos($message,'harini') !== false ||
    strpos($message,'today') !== false
){
    $q = $conn->query("
        SELECT *
        FROM program
        WHERE TarikhProgram = CURDATE()
        AND StatusProgram='Aktif'
    ");
    $response = formatProgramList($q, "📅 PROGRAM HARI INI", "Tiada program yang dijadualkan untuk hari ini.");
}

/* ==========================
   3. PROGRAM MINGGU INI
========================== */
elseif(
    strpos($message,'minggu') !== false ||
    strpos($message,'week') !== false
){
    $q = $conn->query("
        SELECT *
        FROM program
        WHERE TarikhProgram BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
        AND StatusProgram='Aktif'
        ORDER BY TarikhProgram ASC
    ");
    $response = formatProgramList($q, "🗓️ PROGRAM MINGGU INI", "Tiada program aktif sepanjang minggu ini.");
}

/* ==========================
   4. PROGRAM AKTIF
========================== */
elseif(
    strpos($message,'aktif') !== false ||
    strpos($message,'terbaru') !== false
){
    $q = $conn->query("
        SELECT *
        FROM program
        WHERE StatusProgram='Aktif'
        AND TarikhProgram >= CURDATE()
        ORDER BY TarikhProgram ASC
        LIMIT 6
    ");
    $response = formatProgramList($q, "📢 SENARAI PROGRAM AKTIF", "Tiada program aktif buat masa sekarang.");
}

/* ==========================
   5. PROGRAM SAYA DAFTAR / KEHADIRAN
========================== */
elseif(
    strpos($message,'saya daftar') !== false ||
    strpos($message,'program saya') !== false ||
    strpos($message,'didaftar') !== false ||
    strpos($message,'kehadiran') !== false
){
    $q = $conn->query("
        SELECT p.*, d.StatusKehadiran
        FROM pendaftaran d
        JOIN program p ON d.IDProgram = p.IDProgram
        WHERE d.IDPengguna = '$userId'
        ORDER BY p.TarikhProgram DESC
    ");
    
    if (!$q || $q->num_rows == 0) {
        $response = "✅ <b>PROGRAM YANG ANDA DAFTAR</b><br>───────────────────<br><i>Anda belum mendaftar mana-mana program lagi.</i><br><br><a href='dashboard.php' style='color: #2563eb; font-weight:600;'> Terokai Program Sekarang ➔</a>";
    } else {
        $response = "✅ <b>PROGRAM YANG ANDA DAFTAR</b><br>───────────────────<br>";
        $count = 1;
        while($r = $q->fetch_assoc()) {
            $tarikh = date('d/m/Y', strtotime($r['TarikhProgram']));
            $nama = htmlspecialchars($r['NamaProgram']);
            $statusKh = htmlspecialchars($r['StatusKehadiran']);
            $badgeColor = ($statusKh == 'Hadir') ? '#10b981' : (($statusKh == 'Tidak Hadir') ? '#ef4444' : '#f59e0b');
            
            $response .= "<b>" . $count . ". " . $nama . "</b><br>";
            $response .= "📅 " . $tarikh . " | Kehadiran: <span style='color:" . $badgeColor . "; font-weight:bold;'>" . $statusKh . "</span><br>";
            $response .= "<a href='program_detail.php?id=" . $r['IDProgram'] . "' style='color: #2563eb; text-decoration: underline; font-weight: 600; font-size: 12px;'>Lihat Butiran ➔</a><br><br>";
            $count++;
        }
    }
}

/* ==========================
   6. PROGRAM DISIMPAN
========================== */
elseif(
    strpos($message,'simpan') !== false ||
    strpos($message,'saved') !== false
){
    $q = $conn->query("
        SELECT p.*
        FROM simpan_program s
        JOIN program p ON s.IDProgram = p.IDProgram
        WHERE s.IDPengguna = '$userId'
        AND p.TarikhProgram >= CURDATE()
    ");
    $response = formatProgramList($q, "💾 SENARAI PROGRAM DISIMPAN", "Tiada senarai program yang disimpan buat masa ini.");
}

/* ==========================
   7. PROGRAM POPULAR
========================== */
elseif(
    strpos($message,'popular') !== false ||
    strpos($message,'hot') !== false ||
    strpos($message,'trending') !== false
){
    $q = $conn->query("
        SELECT p.*, COUNT(d.IDPendaftaran) as total
        FROM program p
        LEFT JOIN pendaftaran d ON p.IDProgram = d.IDProgram
        WHERE p.StatusProgram='Aktif'
        GROUP BY p.IDProgram
        ORDER BY total DESC
        LIMIT 5
    ");
    
    if (!$q || $q->num_rows == 0) {
        $response = "🔥 <b>TOP PROGRAM POPULAR</b><br>───────────────────<br><i>Tiada data program popular.</i>";
    } else {
        $response = "🔥 <b>TOP PROGRAM POPULAR</b><br>───────────────────<br>";
        $count = 1;
        while($r = $q->fetch_assoc()) {
            $nama = htmlspecialchars($r['NamaProgram']);
            $total = $r['total'];
            $id = $r['IDProgram'];
            $response .= "<b>" . $count . ". " . $nama . "</b> (" . $total . " pendaftar)<br>";
            $response .= "<a href='program_detail.php?id=" . $id . "' style='color: #2563eb; text-decoration: underline; font-weight: 600; font-size: 12px;'>Lihat Program ➔</a><br><br>";
            $count++;
        }
    }
}

/* ==========================
   8. FREQUENTLY ASKED QUESTIONS (FAQ)
========================== */
elseif(
    strpos($message,'cara') !== false ||
    strpos($message,'macam mana') !== false ||
    strpos($message,'how') !== false ||
    strpos($message,'soalan') !== false ||
    strpos($message,'faq') !== false
){
    $response = "💡 <b>PANDUAN PENGGUNA UNIHUB</b><br>───────────────────<br>" .
                "1️⃣ <b>Bagaimana cara mendaftar program?</b><br>" .
                "Pilih mana-mana program aktif di Laman Utama dan tekan butang <i>'Lihat Butiran'</i> -> <i>'Daftar Program'</i>.<br><br>" .
                "2️⃣ <b>Bagaimana cara isi kehadiran & feedback?</b><br>" .
                "Selepas program tamat, tekan ikon loceng notifikasi 🔔 atau pergi ke halaman <i>'Program Didaftar'</i> untuk mengemaskini kehadiran anda.<br><br>" .
                "3️⃣ <b>Bagaimana simpan program kegemaran?</b><br>" .
                "Tekan butang <i>'💾 Simpan Program'</i> pada mana-mana kad program.";
}

/* ==========================
   9. DYNAMIC CATEGORY SEARCH
========================== */
elseif(
    strpos($message,'sukan') !== false ||
    strpos($message,'akademik') !== false ||
    strpos($message,'seminar') !== false ||
    strpos($message,'kebudayaan') !== false ||
    strpos($message,'teknologi') !== false ||
    strpos($message,'kerjaya') !== false ||
    strpos($message,'keagamaan') !== false ||
    strpos($message,'sukarelawan') !== false
){
    $keywords = ['sukan', 'akademik', 'seminar', 'kebudayaan', 'teknologi', 'kerjaya', 'keagamaan', 'sukarelawan'];
    $matched = 'sukan';
    foreach($keywords as $kw) {
        if(strpos($message, $kw) !== false) {
            $matched = $kw;
            break;
        }
    }
    
    $q = $conn->query("
        SELECT p.*
        FROM program p
        LEFT JOIN kategori_program k ON p.IDKategori = k.IDKategori
        WHERE (k.NamaKategori LIKE '%$matched%' OR p.NamaProgram LIKE '%$matched%' OR p.Deskripsi LIKE '%$matched%')
        AND p.StatusProgram='Aktif'
        AND p.TarikhProgram >= CURDATE()
    ");
    
    $title = "📂 PROGRAM KATEGORI: " . strtoupper($matched);
    $response = formatProgramList($q, $title, "Tiada program kategori " . $matched . " akan datang dijumpai.");
}

/* ==========================
   10. GENERAL SEARCH BY KEYWORD
========================== */
else {
    $searchKey = mysqli_real_escape_string($conn, $message);
    
    $q = $conn->query("
        SELECT *
        FROM program
        WHERE (NamaProgram LIKE '%$searchKey%' OR Deskripsi LIKE '%$searchKey%' OR Lokasi LIKE '%$searchKey%')
        AND StatusProgram='Aktif'
        AND TarikhProgram >= CURDATE()
        LIMIT 5
    ");
    
    if ($q && $q->num_rows > 0) {
        $response = formatProgramList($q, "🔍 HASIL CARIAN: '" . htmlspecialchars($message) . "'");
    } else {
        $response = "🤖 <b>Maaf, saya tidak menjumpai program mengikut carian tersebut.</b><br><br>" .
                    "Sila cuba kata kunci lain atau pilih pilihan pantas di bawah:<br>───────────────────<br>" .
                    "• 📢 <i>Program aktif</i><br>" .
                    "• 📅 <i>Program hari ini</i><br>" .
                    "• 🗓️ <i>Program minggu ini</i><br>" .
                    "• 🔥 <i>Program popular</i><br>" .
                    "• ✅ <i>Program saya daftar</i><br>" .
                    "• 💾 <i>Program simpanan</i>";
    }
}

/* ==========================
   SAVE CHAT HISTORY
========================== */
$soalan = mysqli_real_escape_string($conn, $message);
$jawapan = mysqli_real_escape_string($conn, strip_tags($response));

$conn->query("
    INSERT INTO chatbot (IDChatbot, IDPengguna, Soalan, Jawapan, TarikhInteraksi)
    VALUES (CONCAT('CB', UNIX_TIMESTAMP(), FLOOR(RAND()*1000)), '$userId', '$soalan', '$jawapan', NOW())
");

echo $response;
?>