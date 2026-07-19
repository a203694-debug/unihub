<?php
include 'config/db.php';
session_start();

$error = "";
if(isset($_POST['login'])) {
    $emel = $_POST['emel'];
    $password = $_POST['password'];
    $sql = "SELECT * FROM pengguna WHERE emel='$emel'";
    $result = $conn->query($sql);
    if($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['kataLaluanHash'])) {
            $_SESSION['IDPengguna'] = $user['IDPengguna'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['peranan'] = $user['peranan'];

            if($user['peranan'] == "Pelajar") {
                header("Location: pelajar/dashboard.php");
                exit();
            }
            if($user['peranan'] == "Penganjur") {
                header("Location: penganjur/dashboard.php");
                exit();
            }
            if($user['peranan'] == "Admin") {
                header("Location: admin/dashboard.php");
                exit();
            }
        } else {
            $error = "Kata laluan tidak betul.";
        }

    } else {
        $error = "Email tidak wujud dalam sistem.";
    }
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - UniHub</title>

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
            width: 400px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 20px 25px -5px rgba(44, 62, 80, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.7);
        }

        .brand-section {
            text-align: center;
            margin-bottom: 28px;
        }

        /* Emoji 🏛️ dengan shadow dan animasi terapung */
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

        /* Tajuk gaya klasik premium menggunakan Playfair Display */
        h2 {
            font-family: 'Playfair Display', serif;
            text-align: center;
            margin: 0 0 10px 0;
            color: #0f172a;
            font-weight: 700;
            font-size: 28px;
            letter-spacing: 0.5px;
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

        .input-group input {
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

        /* Butang mata untuk show/hide password */
        .toggle-password {
            cursor: pointer;
            color: #94a3b8;
            font-size: 18px;
            display: flex;
            align-items: center;
            transition: color 0.2s;
            margin-left: 8px;
        }

        .toggle-password:hover {
            color: #2f80ed;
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

        .signup-link-container {
            text-align: center; 
            margin-top: 16px; 
            font-size: 13px;
            color: #334155;
            font-weight: 500;
        }

        .signup-link-container a {
            color: #2f80ed; 
            text-decoration: none;
            font-weight: 600;
        }

        .signup-link-container a:hover {
            text-decoration: underline;
        }

        .footer {
            text-align: center;
            font-size: 12px;
            color: #475569;
            margin-top: 28px;
            font-weight: 500;
            line-height: 1.4;
            border-top: 1px solid #e2e8f0;
            padding-top: 16px;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 13px;
            text-align: center;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="brand-section">
        <div class="logo-emoji">🏛️</div>
        <h2>UNIHUB</h2>
    </div>

    <?php if(!empty($error)) { ?>
        <div class="error-box">
            <i class='bx bx-error-circle' style="font-size: 16px;"></i>
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="input-group">
            <span class="icon-span"><i class='bx bx-envelope'></i></span>
            <input type="email" name="emel" placeholder="Email" required>
        </div>

        <div class="input-group">
            <span class="icon-span"><i class='bx bx-lock-alt'></i></span>
            <input type="password" name="password" id="passwordInput" placeholder="Kata Laluan" required>
            <span class="toggle-password" onclick="togglePasswordVisibility()">
                <i class='bx bx-hide' id="eyeIcon"></i>
            </span>
        </div>

        <button type="submit" name="login">Log Masuk</button>

        <div class="signup-link-container">
            Belum ada akaun? 
            <a href="signup.php">Daftar di sini</a>
        </div>

    </form>

    <div class="footer">
        UniHub © 2026
    </div>

</div>

<script>
    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('passwordInput');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.className = 'bx bx-show'; // Tukar ikon ke mata terbuka
        } else {
            passwordInput.type = 'password';
            eyeIcon.className = 'bx bx-hide'; // Tukar ikon ke mata tertutup
        }
    }
</script>

</body>
</html>