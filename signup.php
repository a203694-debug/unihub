<?php include 'config/db.php'; ?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - UniHub</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #eef2f7 0%, #e4ecf5 100%);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 40px;
            border-radius: 16px;
            width: 420px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 20px 25px -5px rgba(44, 62, 80, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.7);
        }

        .brand-section {
            text-align: center; 
            margin-bottom: 32px;
        }

        .logo-emoji {
            font-size: 42px;
            line-height: 1;
            margin-bottom: 12px;
            display: inline-block;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-4px); }
            100% { transform: translateY(0px); }
        }

        .brand-title {
            font-family: 'Playfair Display', serif;
            margin: 0; 
            color: #0f172a; 
            font-weight: 700;
            letter-spacing: 0.5px;
            font-size: 28px;
        }

        .brand-subtitle {
            margin: 6px 0 0; 
            font-size: 13px; 
            color: #334155; 
            font-weight: 500;
            line-height: 1.4;
        }

        .input-group {
            display: flex;
            align-items: center;
            border: 1px solid #cbd5e1; 
            border-radius: 12px;
            padding: 12px 16px;
            margin-bottom: 16px;
            background: #f8fafc;
            transition: all 0.2s ease;
        }

        .input-group .icon-span {
            margin-right: 12px;
            color: #64748b; 
            font-size: 18px;
            display: flex;
            align-items: center;
        }

        .input-group input,
        .input-group select {
            border: none;
            outline: none;
            width: 100%;
            background: transparent;
            font-size: 14px;
            color: #0f172a; 
            font-weight: 500;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .input-group input::placeholder {
            color: #64748b; 
        }

        .input-group:focus-within {
            border-color: #2f80ed;
            box-shadow: 0 0 0 4px rgba(47, 128, 237, 0.15);
            background: #fff;
        }

        .input-group:focus-within .icon-span {
            color: #2f80ed;
        }

        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #2f80ed 0%, #1d4ed8 100%);
            border: none;
            color: white;
            font-size: 15px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(47, 128, 237, 0.2);
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(47, 128, 237, 0.3);
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
        }

        button:active {
            transform: translateY(1px);
        }

        /* Container untuk link beralih ke login page */
        .login-link-container {
            text-align: center; 
            margin-top: 18px; 
            font-size: 13px;
            color: #334155;
            font-weight: 500;
            line-height: 1.6; /* Tambah sikit line height untuk spacing atas bawah */
        }

        .login-link-container a {
            color: #2f80ed; 
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            margin-top: 2px; /* Letak space sikit lepas dia turun bawah */
        }

        .login-link-container a:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #475569; 
            margin-top: 28px;
            font-weight: 500;
            border-top: 1px solid #e2e8f0;
            padding-top: 16px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="brand-section">
        <div class="logo-emoji">🏛️</div>
        <h2 class="brand-title">UNIHUB</h2>
        <p class="brand-subtitle">Sistem Pengurusan dan Penjejakan Acara Universiti</p>
    </div>

    <form method="POST" action="signup.php">

        <div class="input-group">
            <span class="icon-span"><i class='bx bx-user'></i></span>
            <input type="text" name="nama" placeholder="Nama Penuh" required>
        </div>

        <div class="input-group">
            <span class="icon-span"><i class='bx bx-id-card'></i></span>
            <input type="text" name="idpengguna" placeholder="No / Matrik" required>
        </div>

        <div class="input-group">
            <span class="icon-span"><i class='bx bx-briefcase-alt-2'></i></span>
            <select name="peranan" required>
                <option value="">Pilih Peranan</option>
                <option value="Pelajar">Pelajar</option>
                <option value="Penganjur">Penganjur</option>
            </select>
        </div>

        <div class="input-group">
            <span class="icon-span"><i class='bx bx-envelope'></i></span>
            <input type="email" name="emel" placeholder="Email" required>
        </div>

        <div class="input-group">
            <span class="icon-span"><i class='bx bx-phone'></i></span>
            <input type="text" name="notel" placeholder="No Telefon">
        </div>

        <div class="input-group">
            <span class="icon-span"><i class='bx bx-lock-alt'></i></span>
            <input type="password" name="password" placeholder="Kata Laluan" required>
        </div>

        <button type="submit" name="submit">Daftar</button>

        <div class="login-link-container">
            Sudah mempunyai akaun? <br> <a href="login.php">Log masuk di sini</a>
        </div>

    </form>

    <div class="footer">
        UniHub &copy; 2026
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