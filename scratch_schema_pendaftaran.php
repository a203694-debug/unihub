<?php
include 'config/db.php';
$res = $conn->query("SHOW CREATE TABLE pendaftaran");
if ($res) {
    $row = $res->fetch_assoc();
    echo $row['Create Table'] . "\n";
}
?>
