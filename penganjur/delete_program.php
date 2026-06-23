<?php
session_start();
include '../config/db.php';

// Security check
if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Penganjur") {
    header("Location: ../login.php");
    exit();
}

// Get ID
if(isset($_GET['id'])) {

    $id = $_GET['id'];
    $idPenganjur = $_SESSION['IDPengguna'];

    // IMPORTANT: only delete own program
    $sql = "DELETE FROM program 
            WHERE IDProgram='$id' 
            AND IDPenganjur='$idPenganjur'";

    if($conn->query($sql)) {
        header("Location: dashboard.php");
    } else {
        echo "Error: " . $conn->error;
    }

} else {
    header("Location: dashboard.php");
}
?>