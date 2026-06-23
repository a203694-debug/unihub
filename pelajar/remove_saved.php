<?php
session_start();
include '../config/db.php';

$id = $_GET['id'];

$conn->query("
    DELETE FROM simpan_program
    WHERE IDSimpan='$id'
");

header("Location: saved_program.php");
exit();
?>