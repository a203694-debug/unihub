<?php
include '../config/db.php';

if(isset($_GET['id'])) {

    $id = $_GET['id'];

    // check if record exists
    $check = $conn->query("SELECT * FROM analitik WHERE IDProgram='$id'");

    if($check->num_rows > 0) {

        // update click count
        $conn->query("UPDATE analitik SET JumlahKlik = JumlahKlik + 1 WHERE IDProgram='$id'");

    } else {

        // insert new record
        $conn->query("INSERT INTO analitik (IDAnalitik, IDProgram, JumlahKlik) 
                      VALUES ('A".rand(1000,9999)."', '$id', 1)");
    }

    // get actual program link
    $result = $conn->query("SELECT PautanProgram FROM program WHERE IDProgram='$id'");
    $data = $result->fetch_assoc();

    // redirect to external form
    header("Location: " . $data['PautanProgram']);
    exit();
}
?>