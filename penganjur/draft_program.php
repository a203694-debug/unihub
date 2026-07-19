<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Penganjur") {
    header("Location: ../login.php");
    exit();
}

$idPenganjur = $_SESSION['IDPengguna'];

$drafts = $conn->query("
SELECT *
FROM program
WHERE IDPenganjur='$idPenganjur'
AND StatusProgram='Draft'
ORDER BY TarikhCipta DESC
");
?>

<h2>Program Draft</h2>

<table border="1" cellpadding="10">

<tr>
<th>Nama</th>
<th>Tarikh</th>
<th>Tindakan</th>
</tr>

<?php while($row = $drafts->fetch_assoc()){ ?>

<tr>

<td>
<?php echo $row['NamaProgram']; ?>
</td>

<td>
<?php echo $row['TarikhProgram']; ?>
</td>

<td>

<a href="edit_program.php?id=<?php echo $row['IDProgram']; ?>">
Edit
</a>

</td>

</tr>

<?php } ?>

</table>