<?php

include 'config/db.php';

$result = $conn->query("
SELECT
u.nama,
u.emel,
p.NamaProgram

FROM pendaftaran d

JOIN pengguna u
ON d.IDPengguna = u.IDPengguna

JOIN program p
ON d.IDProgram = p.IDProgram

WHERE d.StatusKehadiran='Belum Isi'
AND p.TarikhProgram < CURDATE()
");

while($row = $result->fetch_assoc()){

    $subject = "Sila Isi Kehadiran";

    $message = "
    Hi {$row['nama']},<br><br>

    Anda masih belum mengisi kehadiran bagi program:<br><br>

    <b>{$row['NamaProgram']}</b><br><br>

    Sila login ke UniHub untuk mengemaskini kehadiran dan maklum balas anda.
    ";

    sendEmail(
        $row['emel'],
        $subject,
        $message
    );

}

echo "Attendance reminders sent.";

?>