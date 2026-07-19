<?php
include '../config/db.php';
session_start();

if(!isset($_SESSION['IDPengguna'])){
    header("Location: ../login.php");
    exit();
}

$userId = $_SESSION['IDPengguna'];

$result = $conn->query("
    SELECT * FROM chatbot
    WHERE IDPengguna='$userId'
    ORDER BY TarikhInteraksi DESC
");
?>

<h2>Chat History</h2>

<?php while($row = $result->fetch_assoc()){ ?>
    <div style="margin-bottom:10px;padding:10px;background:#f1f5f9;">
        <b>You:</b> <?= $row['Soalan'] ?><br>
        <b>Bot:</b> <?= $row['Jawapan'] ?><br>
        <small><?= $row['TarikhInteraksi'] ?></small>
    </div>
<?php } ?>