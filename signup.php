<?php include 'config/db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up - UniHub</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f7;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 35px 40px;
            border-radius: 14px;
            width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 600;
        }

        .input-group {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 14px;
            background: #fafafa;
            transition: 0.2s;
        }

        .input-group span {
            margin-right: 10px;
            color: #888;
        }

        .input-group input,
        .input-group select {
            border: none;
            outline: none;
            width: 100%;
            background: transparent;
            font-size: 14px;
        }

        .input-group:focus-within {
            border-color: #4facfe;
            box-shadow: 0 0 5px rgba(79,172,254,0.2);
            background: #fff;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2f80ed;
            border: none;
            color: white;
            font-size: 15px;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #2563c9;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #888;
            margin-top: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <div style="text-align:center; margin-bottom:20px;">
    <div style="font-size:34px;">🏛️</div>
    
    <h2 style="margin:5px 0 0; color:#2c3e50; font-weight:600;">
        UNIHUB
    </h2>
    
    <p style="margin:5px 0 0; font-size:12px; color:#888;">
        Sistem Pengurusan dan Penjejakan Acara Universiti
    </p>
</div>

    <form method="POST" action="signup.php">

        <div class="input-group">
            <span>👤</span>
            <input type="text" name="nama" placeholder="Nama" required>
        </div>

        <div class="input-group">
            <span>🎓</span>
            <input type="text" name="idpengguna" placeholder="No / Matrik" required>
        </div>

        <div class="input-group">
            <span>🧾</span>
            <select name="peranan" required>
                <option value="">Pilih Peranan</option>
                <option value="Pelajar">Pelajar</option>
                <option value="Penganjur">Penganjur</option>
                <option value="Admin">Admin</option>
            </select>
        </div>

        <div class="input-group">
            <span>✉️</span>
            <input type="email" name="emel" placeholder="Email" required>
        </div>

        <div class="input-group">
            <span>📞</span>
            <input type="text" name="notel" placeholder="No Telefon">
        </div>

        <div class="input-group">
            <span>🔒</span>
            <input type="password" name="password" placeholder="Kata Laluan" required>
        </div>

        <button type="submit" name="submit">Daftar</button>

    </form>

    <div class="footer">
        UniHub © 2026
    </div>

</div>

<?php

if(isset($_POST['submit'])) {

    $id = $_POST['idpengguna'];
    $nama = $_POST['nama'];
    $peranan = $_POST['peranan'];
    $emel = $_POST['emel'];
    $notel = $_POST['notel'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO pengguna 
    (IDPengguna, nama, emel, noTelefon, kataLaluanHash, peranan)
    VALUES 
    ('$id', '$nama', '$emel', '$notel', '$password', '$peranan')";

    if($conn->query($sql)) {

        echo "
        <script>
            alert('Pendaftaran berjaya.');
            window.location = 'login.php';
        </script>
        ";

    } else {

        if ($conn->errno == 1062) {
            echo "
            <script>
                alert('No Matrik atau emel sudah wujud. Sila gunakan yang lain.');
                window.location = 'signup.php';
            </script>
            ";
        } else {
            echo "
            <script>
                alert('Ralat berlaku. Sila cuba sebentar lagi.');
                window.location = 'signup.php';
            </script>
            ";
        }
    }
}
?>

</body>
</html>