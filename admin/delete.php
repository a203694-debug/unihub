<?php
include '../config/db.php';

$id = $_GET['id'];

$conn->query("DELETE FROM program WHERE IDProgram='$id'");

header("Location: dashboard.php");