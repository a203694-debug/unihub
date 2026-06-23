<?php
session_start();
include '../config/db.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Program Report</title>

    <style>
        body {
            font-family: Arial;
            padding: 30px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        .print-btn {
            margin-top: 20px;
            padding: 10px 15px;
            background: #1f3c88;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>

<body>

<h2>Laporan Program</h2>

<table>
    <tr>
        <th>Nama Program</th>
        <th>Tarikh</th>
        <th>Lokasi</th>
        <th>Status</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM program");

    while($row = $result->fetch_assoc()) {
    ?>
    <tr>
        <td><?php echo $row['NamaProgram']; ?></td>
        <td><?php echo $row['TarikhProgram']; ?></td>
        <td><?php echo $row['Lokasi']; ?></td>
        <td><?php echo $row['StatusProgram']; ?></td>
    </tr>
    <?php } ?>

</table>

<button class="print-btn" onclick="window.print()">Print / Save PDF</button>

</body>
</html>