<?php
// Sekatan keselamatan: Pastikan session dah bermula
if(!isset($_SESSION['IDPengguna'])) {
    exit();
}

$idPelajar = $_SESSION['IDPengguna'];
$hariIni = date('Y-m-d');
$esok = date('Y-m-d', strtotime('+1 day'));

$notifList = [];

/* ==========================================================================
   1. LOGIK REMINDER: Cari program yang student dah daftar yang akan berlangsung ESOK
   ========================================================================== */
$sqlEsok = "
    SELECT p.IDProgram, p.NamaProgram, p.MasaProgram, p.Lokasi 
    FROM pendaftaran pd
    JOIN program p ON pd.IDProgram = p.IDProgram
    WHERE pd.IDPelajar = '$idPelajar'
    AND p.TarikhProgram = '$esok'
";

$queryEsok = $conn->query($sqlEsok);

// Semak jika query pendaftaran esok berjaya
if ($queryEsok) {
    while($row = $queryEsok->fetch_assoc()) {
        $notifList[] = [
            'jenis' => 'reminder',
            'tajuk' => '📅 PERINGATAN: Program Esok!',
            'mesej' => "Jangan lupa janji temu anda esok untuk program <strong>" . htmlspecialchars($row['NamaProgram']) . "</strong>.",
            'info' => "📍 Lokasi: " . htmlspecialchars($row['Lokasi']) . " | ⏰ Masa: " . date('h:i A', strtotime($row['MasaProgram'])),
            'pautan' => "#"
        ];
    }
}

/* ==========================================================================
   2. LOGIK FEEDBACK: Cari program dah lepas/hari ni yang student BELUM hantar feedback
   ========================================================================== */
// Nota: Jika keluar ralat sebelum ini, pastikan nama table 'maklum_balas' & kolum sama dengan phpMyAdmin anda
$sqlFeedback = "
    SELECT p.IDProgram, p.NamaProgram 
    FROM pendaftaran pd
    JOIN program p ON pd.IDProgram = p.IDProgram
    WHERE pd.IDPelajar = '$idPelajar'
    AND p.TarikhProgram <= '$hariIni'
    AND p.IDProgram NOT IN (
        SELECT IDProgram FROM maklum_balas WHERE IDPelajar = '$idPelajar'
    )
";

$queryFeedback = $conn->query($sqlFeedback);

// 🔥 SEKATAN RALAT: Jika query gagal (sebab nama table/kolum salah), sistem takkan crash
if ($queryFeedback) {
    while($row = $queryFeedback->fetch_assoc()) {
        $notifList[] = [
            'jenis' => 'feedback',
            'tajuk' => '⭐ MOHON MAKLUM BALAS',
            'mesej' => "Program <strong>" . htmlspecialchars($row['NamaProgram']) . "</strong> telah selesai. Sila luangkan masa untuk memberikan maklum balas anda.",
            'info' => "Klik di sini untuk isi borang maklum balas.",
            'pautan' => "submit_feedback.php?id=" . $row['IDProgram']
        ];
    }
} else {
    // Menyimpan log ralat ke dalam file log XAMPP secara senyap untuk rujukan dev
    error_log("UniHub SQL Error (Feedback Query): " . $conn->error);
}

// Kira jumlah keseluruhan notifikasi aktif (Reminder + Feedback)
$notifStudentCount = count($notifList);
?>