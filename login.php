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
<html>
<head>
    <title>Login UniHub</title>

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
            width: 380px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2c3e50;
            font-weight: 600;
        }

        .icon {
            text-align: center;
            font-size: 34px;
            margin-bottom: 10px;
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

        .input-group input {
            border: none;
            outline: none;
            width: 100%;
            background: transparent;
            font-size: 14px;
        }

        .input-group:focus-within {
            border-color: #2f80ed;
            box-shadow: 0 0 5px rgba(47,128,237,0.2);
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

        .error-box {
            background: #ffe5e5;
            color: #b30000;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 13px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="icon">🏛️</div>

    <h2>UNIHUB</h2>

    <?php if(!empty($error)) { ?>
        <div class="error-box">
            <?php echo $error; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div class="input-group">
            <span>📧</span>
            <input type="email" name="emel" placeholder="Email" required>
        </div>

        <div class="input-group">
            <span>🔒</span>
            <input type="password" name="password" placeholder="Kata Laluan" required>
        </div>

        <button type="submit" name="login">Login</button>

        <div style="text-align:center; margin-top:12px; font-size:13px;">
            Belum ada akaun?
            <a href="signup.php" style="color:#2f80ed; text-decoration:none;">
                Daftar di sini
            </a>
        </div>

    </form>

    <div class="footer">
        Sistem Pengurusan dan Penjejakan Acara Universiti
    </div>

</div>

</body>
</html>