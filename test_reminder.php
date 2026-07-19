<?php

include 'config/db.php';
include 'config/mail.php';

/* FAKE DATA TEST (no need real date) */
$result = $conn->query("
SELECT 
p.NamaProgram,
p.TarikhProgram,
u.nama,
u.emel
FROM pendaftaran d
JOIN pengguna u ON d.IDPengguna = u.IDPengguna
JOIN program p ON d.IDProgram = p.IDProgram
LIMIT 1
");

if($result->num_rows == 0){
    die("No registration data found");
}

$row = $result->fetch_assoc();

$subject = "🧪 TEST EMAIL UniHub Reminder";

$message = "
<h2>TEST EMAIL</h2>

Hi {$row['nama']},<br><br>

This is a test reminder email.<br><br>

<b>Program:</b> {$row['NamaProgram']}<br>
<b>Date:</b> {$row['TarikhProgram']}<br><br>

If you receive this, email system is working ✅
";

if(sendEmail($row['emel'], $subject, $message)){
    echo "✅ TEST EMAIL SENT SUCCESSFULLY";
}else{
    echo "❌ FAILED TO SEND";
}

?>