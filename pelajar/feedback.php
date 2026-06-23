<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

/* CHECK ATTENDANCE */
$check = $conn->query("
    SELECT StatusKehadiran 
    FROM pendaftaran 
    WHERE IDPendaftaran='$id'
")->fetch_assoc();

if($check['StatusKehadiran'] != "Hadir"){
    echo "❌ Anda hanya boleh beri feedback jika hadir program";
    exit();
}

/* HANDLE SUBMIT */
if(isset($_POST['submit'])){

    $feedback = $_POST['feedback'];

    $conn->query("
        UPDATE pendaftaran
        SET Feedback='$feedback'
        WHERE IDPendaftaran='$id'
    ");

    header("Location: my_registration.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback Program</title>

<style>
body{
    font-family:'Segoe UI',sans-serif;
    background:#f1f5f9;
    margin:0;
    padding:40px;
}

.container{
    max-width:600px;
    margin:auto;
    background:white;
    border-radius:20px;
    padding:30px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

h2{
    margin-top:0;
    color:#1e293b;
    font-size:24px;
}

.info{
    background:#ecfeff;
    padding:12px;
    border-radius:10px;
    font-size:13px;
    color:#155e75;
    margin-bottom:20px;
}

textarea{
    width:100%;
    height:160px;
    padding:14px;
    border-radius:12px;
    border:1px solid #cbd5e1;
    font-size:14px;
    resize:none;
    outline:none;
    transition:0.2s;
}

textarea:focus{
    border-color:#3b82f6;
    box-shadow:0 0 0 3px rgba(59,130,246,0.15);
}

button{
    width:100%;
    margin-top:15px;
    padding:12px;
    background:#10b981;
    color:white;
    border:none;
    border-radius:12px;
    font-weight:600;
    cursor:pointer;
    transition:0.2s;
}

button:hover{
    background:#059669;
    transform:translateY(-2px);
}

.back{
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    color:#64748b;
    font-size:13px;
}

.back:hover{
    color:#1e293b;
}
</style>

</head>

<body>

<div class="container">

<h2>⭐ Feedback Program</h2>

<div class="info">
💡 Feedback anda akan membantu penambahbaikan program pada masa akan datang.
</div>

<form method="POST">

    <textarea name="feedback" required
    placeholder="Tulis feedback anda di sini..."></textarea>

    <button type="submit" name="submit">
        🚀 Hantar Feedback
    </button>

</form>

<a class="back" href="my_registration.php">
⬅ Kembali ke My Programs
</a>

</div>

</body>
</html>