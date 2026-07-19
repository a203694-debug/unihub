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

/* ==========================
   GREETING
========================== */
if(
    strpos($message,'hi') !== false ||
    strpos($message,'hai') !== false ||
    strpos($message,'hello') !== false ||
    strpos($message,'assalamualaikum') !== false
){
    // Kemaskan jarak baris dan struktur poin mesej aluan
    $response = "👋 <b>Hai " . $_SESSION['nama'] . "!</b><br><br>" .
                "Saya <b>UniHub Assistant</b> 🤖<br><br>" .
                "Saya boleh membantu anda mencari maklumat berikut:<br>" .
                "• 📢 Program aktif<br>" .
                "• 📅 Program hari ini<br>" .
                "• 🗓️ Program minggu ini<br>" .
                "• 🔥 Program popular<br>" .
                "• 🏀 Program sukan<br>" .
                "• 📚 Program akademik<br>" .
                "• ✅ Program yang saya daftar<br>" .
                "• 💾 Program yang saya simpan<br><br>" .
                "Cuba taip salah satu perkara di atas! 😊";
}

/* ==========================
   PROGRAM HARI INI
========================== */
elseif(
    strpos($message,'hari ini') !== false
){
    $q = $conn->query("
        SELECT NamaProgram
        FROM program
        WHERE TarikhProgram = CURDATE()
        AND StatusProgram='Aktif'
    ");

    if($q->num_rows > 0){
        $response = "📅 <b>PROGRAM HARI INI</b><br>───────────────────<br>";
        while($r = $q->fetch_assoc()){
            $response .= "• " . $r['NamaProgram'] . "<br>";
        }
    }else{
        $response = "📅 <b>PROGRAM HARI INI</b><br>───────────────────<br><i>Tiada program yang dijadualkan untuk hari ini.</i>";
    }
}

/* ==========================
   MINGGU INI
========================== */
elseif(
    strpos($message,'minggu') !== false
){
    $q = $conn->query("
        SELECT NamaProgram,TarikhProgram
        FROM program
        WHERE TarikhProgram
        BETWEEN CURDATE()
        AND DATE_ADD(CURDATE(),INTERVAL 7 DAY)
        AND StatusProgram='Aktif'
        ORDER BY TarikhProgram ASC
    ");

    if($q->num_rows > 0){
        $response = "🗓️ <b>PROGRAM MINGGU INI</b><br>───────────────────<br>";
        while($r=$q->fetch_assoc()){
            // Tukar format tarikh sikit biar nampak kemas
            $formatted_date = date('d/m/Y', strtotime($r['TarikhProgram']));
            $response .= "• " . $r['NamaProgram'] . " <i>(" . $formatted_date . ")</i><br>";
        }
    }else{
        $response = "🗓️ <b>PROGRAM MINGGU INI</b><br>───────────────────<br><i>Tiada program aktif sepanjang minggu ini.</i>";
    }
}

/* ==========================
   PROGRAM AKTIF
========================== */
elseif(
    strpos($message,'aktif') !== false
){
    $q = $conn->query("
        SELECT NamaProgram
        FROM program
        WHERE StatusProgram='Aktif'
        AND TarikhProgram >= CURDATE()
    ");

    if($q->num_rows > 0){
        $response = "📢 <b>SENARAI PROGRAM AKTIF</b><br>───────────────────<br>";
        while($r=$q->fetch_assoc()){
            $response .= "• " . $r['NamaProgram'] . "<br>";
        }
    }else{
        $response = "📢 <b>SENARAI PROGRAM AKTIF</b><br>───────────────────<br><i>Tiada program aktif buat masa sekarang.</i>";
    }
}

/* ==========================
   PROGRAM SUKAN
========================== */
elseif(
    strpos($message,'sukan') !== false
){
    $q = $conn->query("
        SELECT p.NamaProgram
        FROM program p
        JOIN kategori_program k
        ON p.IDKategori=k.IDKategori
        WHERE k.NamaKategori LIKE '%Sukan%'
        AND p.TarikhProgram >= CURDATE()
    ");

    if($q->num_rows > 0){
        $response = "🏀 <b>PROGRAM KATEGORI SUKAN</b><br>───────────────────<br>";
        while($r=$q->fetch_assoc()){
            $response .= "• " . $r['NamaProgram'] . "<br>";
        }
    }else{
        $response = "🏀 <b>PROGRAM KATEGORI SUKAN</b><br>───────────────────<br><i>Tiada program sukan akan datang dijumpai.</i>";
    }
}

/* ==========================
   AKADEMIK
========================== */
elseif(
    strpos($message,'akademik') !== false
){
    $q = $conn->query("
        SELECT p.NamaProgram
        FROM program p
        JOIN kategori_program k
        ON p.IDKategori=k.IDKategori
        WHERE k.NamaKategori LIKE '%Akademik%'
        AND p.TarikhProgram >= CURDATE()
    ");

    if($q->num_rows > 0){
        $response = "📚 <b>PROGRAM KATEGORI AKADEMIK</b><br>───────────────────<br>";
        while($r=$q->fetch_assoc()){
            $response .= "• " . $r['NamaProgram'] . "<br>";
        }
    }else{
        $response = "📚 <b>PROGRAM KATEGORI AKADEMIK</b><br>───────────────────<br><i>Tiada program akademik akan datang dijumpai.</i>";
    }
}

/* ==========================
   PROGRAM SAYA DAFTAR
========================== */
elseif(
    strpos($message,'saya daftar') !== false ||
    strpos($message,'program saya') !== false
){
    $q = $conn->query("
        SELECT p.NamaProgram
        FROM pendaftaran d
        JOIN program p
        ON d.IDProgram=p.IDProgram
        WHERE d.IDPengguna='$userId'
    ");

    if($q->num_rows > 0){
        $response = "✅ <b>PROGRAM YANG ANDA DAFTAR</b><br>───────────────────<br>";
        while($r=$q->fetch_assoc()){
            $response .= "• " . $r['NamaProgram'] . "<br>";
        }
    }else{
        $response = "✅ <b>PROGRAM YANG ANDA DAFTAR</b><br>───────────────────<br><i>Anda belum mendaftar mana-mana program lagi.</i>";
    }
}

/* ==========================
   PROGRAM DISIMPAN
========================== */
elseif(
    strpos($message,'simpan') !== false
){
    $q = $conn->query("
        SELECT p.NamaProgram
        FROM simpan_program s
        JOIN program p
        ON s.IDProgram=p.IDProgram
        WHERE s.IDPengguna='$userId'
    ");

    if($q->num_rows > 0){
        $response = "💾 <b>SENARAI PROGRAM DISIMPAN</b><br>───────────────────<br>";
        while($r=$q->fetch_assoc()){
            $response .= "• " . $r['NamaProgram'] . "<br>";
        }
    }else{
        $response = "💾 <b>SENARAI PROGRAM DISIMPAN</b><br>───────────────────<br><i>Tiada senarai program yang disimpan buat masa ini.</i>";
    }
}

/* ==========================
   PROGRAM POPULAR
========================== */
elseif(
    strpos($message,'popular') !== false
){
    $q = $conn->query("
        SELECT
        p.NamaProgram,
        COUNT(d.IDPendaftaran) as total
        FROM program p
        LEFT JOIN pendaftaran d
        ON p.IDProgram=d.IDProgram
        GROUP BY p.IDProgram
        ORDER BY total DESC
        LIMIT 5
    ");

    $response = "🔥 <b>TOP 5 PROGRAM POPULAR</b><br>───────────────────<br>";
    while($r=$q->fetch_assoc()){
        $response .= "• " . $r['NamaProgram'] . " <b>(" . $r['total'] . " pendaftar)</b><br>";
    }
}

/* ==========================
   JUMLAH PROGRAM
========================== */
elseif(
    strpos($message,'berapa program') !== false
){
    $q = $conn->query("
        SELECT COUNT(*) as total
        FROM program
        WHERE StatusProgram='Aktif'
        AND TarikhProgram >= CURDATE()
    ");

    $row = $q->fetch_assoc();
    $response = "📊 <b>UniHub Info:</b> Terdapat <b>" . $row['total'] . " program aktif</b> yang sedia untuk disertai sekarang!";
}

/* ==========================
   FALLBACK
========================== */
else {
    // Susun suapan cadangan mesej ralat jika kata kunci tidak ditemui
    $response = "🤖 <b>Maaf, saya tidak begitu faham arahan tersebut.</b><br><br>" .
                "Sila cuba taip kata kunci ringkas seperti di bawah:<br>───────────────────<br>" .
                "• 📢 <i>Program aktif</i><br>" .
                "• 📅 <i>Program hari ini</i><br>" .
                "• 🗓️ <i>Program minggu ini</i><br>" .
                "• 🔥 <i>Program popular</i><br>" .
                "• 🏀 <i>Program sukan</i><br>" .
                "• 📚 <i>Program akademik</i><br>" .
                "• ✅ <i>Program saya</i><br>" .
                "• 💾 <i>Program simpan</i><br>" .
                "• 📊 <i>Berapa program aktif</i>";
}

/* ==========================
   SAVE CHAT HISTORY
========================== */
$soalan = mysqli_real_escape_string($conn,$message);
$jawapan = mysqli_real_escape_string($conn,strip_tags($response));

$conn->query("
INSERT INTO chatbot
(
IDChatbot,
IDPengguna,
Soalan,
Jawapan,
TarikhInteraksi
)
VALUES
(
CONCAT('CB',UNIX_TIMESTAMP()),
'$userId',
'$soalan',
'$jawapan',
NOW()
)
");

echo $response;
?>