<?php
session_start();
include '../config/db.php';

// Sekatan akses Admin
if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Admin"){
    header("Location: ../login.php");
    exit();
}

if(isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Elakkan admin daripada terpadam akaun sendiri secara tidak sengaja
    if($id == $_SESSION['IDPengguna']) {
        echo "<script>alert('Anda tidak boleh memadam akaun anda sendiri yang sedang aktif!'); window.location.href='pengguna.php';</script>";
        exit();
    }

    // Padam pengguna dari database
    $stmt = $conn->prepare("DELETE FROM pengguna WHERE IDPengguna = ?");
    $stmt->bind_param("s", $id);
    
    if($stmt->execute()) {
        header("Location: pengguna.php?status=success");
    } else {
        header("Location: pengguna.php?status=failed");
    }
    $stmt->close();
} else {
    header("Location: pengguna.php");
}
exit();
?>