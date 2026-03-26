<?php
session_start();

// AKUN
$user_benar = "admin";
$pass_benar = "12345";
$user_benar = "rei";
$pass_benar = "12345";
$pesan = "";

// SESSION LOGIN 
if (isset($_SESSION["login"]) && $_SESSION["login"] == true) {
    header("Location: dashboard.php");
    exit();
}

// CEK 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username == $user_benar && $password == $pass_benar) {

        $_SESSION["login"] = true;
        $_SESSION["username"] = $username;

        header("Location: dashboard.php");
        exit();

    } else {
        $pesan = "Percobaan Gagal";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Halaman Login</title>

<style>
body {
    background-color: #fafafa;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.login-container {
    background-color: #ffffff;
    border: 1px solid #dbdbdb;
    padding: 40px;
    width: 350px;
    text-align: center;
    box-sizing: border-box;
}

.login-title {
    font-size: 20px;
    font-weight: 600;
    margin-bottom: 35px;
    color: #262626;
}

.input-group { margin-bottom: 10px; }

.input-group input {
    width: 100%;
    padding: 10px 8px;
    border: 1px solid #dbdbdb;
    background-color: #fafafa;
    font-size: 12px;
}

.login-btn {
    width: 100%;
    padding: 8px;
    background-color: #0095f6;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    font-size: 14px;
    cursor: pointer;
    margin-top: 10px;
}

.login-btn:hover { background-color: #1877f2; }

.divider {
    display: flex;
    align-items: center;
    margin: 20px 0;
}

.divider .line {
    flex-grow: 1;
    height: 1px;
    background-color: #dbdbdb;
}

.divider .text {
    margin: 0 15px;
    color: #737373;
    font-size: 13px;
    font-weight: 600;
}

.forgot-password {
    color: #00376b;
    font-size: 12px;
    text-decoration: none;
    display: block;
    margin-top: 15px;
}

/* PESAN ERROR */
.error {
    background:#ff4d4f;
    color:#fff;
    padding:8px;
    border-radius:6px;
    margin-top:12px;
    font-size:13px;
}
</style>
</head>

<body>

<div class="login-container">

    <div class="login-title">you must to login first</div>
    
    <form method="post">

        <div class="input-group">
            <input type="text" name="username"
                   placeholder="Username" required>
        </div>

        <div class="input-group">
            <input type="password" name="password"
                   placeholder="Kata Sandi" required>
        </div>

        <button type="submit" class="login-btn">Log in</button>

    </form>

    <!-- NOTIF GAGAL -->
    <?php if ($pesan != ""): ?>
        <div class="error"><?php echo $pesan; ?></div>
    <?php endif; ?>

    <div class="divider">
        <div class="line"></div>
        <div class="text">ATAU</div>
        <div class="line"></div>
    </div>

    <a href="#" class="forgot-password">Lupa kata sandi?</a>

</div>

</body>
</html>