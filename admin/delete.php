<?php
session_start();
include '../config/db.php';

if(!isset($_SESSION['IDPengguna']) || $_SESSION['peranan'] != "Admin"){
    header("Location: ../login.php");
    exit();
}

$id = $_GET['id'];

$conn->query("DELETE FROM program WHERE IDProgram='$id'");

header("Location: dashboard.php");
exit();