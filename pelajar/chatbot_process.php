<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna'])){
    echo "Session expired";
    exit();
}

$userId = $_SESSION['IDPengguna'];

$message = isset($_POST['message']) ? strtolower(trim($_POST['message'])) : "";

if(empty($message)){
    echo "Tiada mesej";
    exit();
}

$response = "";

/* ======================
   GREETING
====================== */
$greet = ['hi','hai','hello','assalamualaikum'];

foreach($greet as $g){
    if(strpos($message,$g) !== false){
        $response = "👋 Hai! Saya UniHub Assistant.\nTanya saya tentang program, kategori atau popular.";
        goto SAVE;
    }
}

/* ======================
   ACTIVE PROGRAM
====================== */
if(strpos($message,'aktif') !== false){

    $q = $conn->query("SELECT NamaProgram FROM program WHERE StatusProgram='Aktif'");

    $response = "📢 Program Aktif:\n";

    while($row = $q->fetch_assoc()){
        $response .= "• ".$row['NamaProgram']."\n";
    }

    goto SAVE;
}

/* ======================
   SUKAN
====================== */
if(strpos($message,'sukan') !== false){

    $q = $conn->query("
        SELECT p.NamaProgram
        FROM program p
        JOIN kategori_program k ON p.IDKategori = k.IDKategori
        WHERE k.NamaKategori LIKE '%Sukan%'
    ");

    $response = "🏀 Program Sukan:\n";

    while($row = $q->fetch_assoc()){
        $response .= "• ".$row['NamaProgram']."\n";
    }

    goto SAVE;
}

/* ======================
   POPULAR (ANALYTICS)
====================== */
if(strpos($message,'popular') !== false){

    $q = $conn->query("
        SELECT p.NamaProgram, COALESCE(SUM(a.JumlahKlik),0) as total
        FROM program p
        LEFT JOIN analitik a ON p.IDProgram=a.IDProgram
        GROUP BY p.IDProgram
        ORDER BY total DESC
        LIMIT 5
    ");

    $response = "🔥 Program Popular:\n";

    while($row = $q->fetch_assoc()){
        $response .= "• {$row['NamaProgram']} ({$row['total']} klik)\n";
    }

    goto SAVE;
}

/* ======================
   LEVEL 3 SMART RECOMMEND
====================== */
if(strpos($message,'cadang') !== false || strpos($message,'recommend') !== false){

    $q = $conn->query("
        SELECT NamaProgram, TarikhProgram
        FROM program
        WHERE StatusProgram='Aktif'
        ORDER BY TarikhProgram DESC
        LIMIT 5
    ");

    $response = "✨ Cadangan Untuk Anda:\n";

    while($row = $q->fetch_assoc()){
        $response .= "• {$row['NamaProgram']} ({$row['TarikhProgram']})\n";
    }

    goto SAVE;
}

/* ======================
   FALLBACK (IMPORTANT FIX)
====================== */
$response = "😅 Saya tak faham.\nCuba:\n- program aktif\n- program sukan\n- program popular\n- cadang program";

/* ======================
   SAVE CHAT (LEVEL 3)
====================== */
SAVE:

$soalan = mysqli_real_escape_string($conn, $_POST['message']);
$jawapan = mysqli_real_escape_string($conn, $response);

$conn->query("
    INSERT INTO chatbot (IDChatbot, IDPengguna, Soalan, Jawapan, TarikhInteraksi)
    VALUES (CONCAT('CB', UNIX_TIMESTAMP()), '$userId', '$soalan', '$jawapan', NOW())
");

echo nl2br(htmlspecialchars($response));
?>