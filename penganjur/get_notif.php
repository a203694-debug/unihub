<?php
include '../config/db.php';
session_start();

$idPenganjur = $_SESSION['IDPengguna'];

$result = $conn->query("
    SELECT * FROM notifikasi 
    WHERE IDPengguna='$idPenganjur' 
    ORDER BY TarikhHantar DESC LIMIT 5
");

$data = [];

while($row = $result->fetch_assoc()){
    $data[] = $row;
}

echo json_encode($data);