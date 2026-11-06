<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if (isset($_POST['register'])) {
    $username   = trim($_POST['username']);
    $password   = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($username === "" || $password === "") {
        $pesan = "Username dan password tidak boleh kosong!";
    } elseif ($password !== $konfirmasi) {
        $pesan = "Konfirmasi password tidak sama!";
    } else {
        $cek = mysqli_prepare($conn, "SELECT id FROM user WHERE username = ?");
        mysqli_stmt_bind_param($cek, "s", $username);
        mysqli_stmt_execute($cek);
        mysqli_stmt_store_result($cek);

        if (mysqli_stmt_num_rows($cek) > 0) {
            $pesan = "Username sudah dipakai, silakan pilih username lain!";
        } else {
            $ins = mysqli_prepare($conn, "INSERT INTO user (username, password) VALUES (?, ?)");
            mysqli_stmt_bind_param($ins, "ss", $username, $password);
            if (mysqli_stmt_execute($ins)) {
                echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
                exit;
            } else {
                $pesan = "Registrasi gagal, coba lagi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Registrasi</title>
</head>

<body>
    <div style="border:1px solid black; display:inline-block; padding:5px;">
        <h1>Halaman Registrasi Akun Mahasiswa</h1>
        <?php if ($pesan != "") echo "<p style='color:red'>" . htmlspecialchars($pesan) . "</p>"; ?>
        <form method="POST" action="">
            <ul>
                <li>Username<br><input type="text" name="username"></li>
                <li>Password<br><input type="password" name="password"></li>
                <li>Konfirmasi Password<br><input type="password" name="konfirmasi"></li>
                <li><input type="submit" name="register" value="Register!"></li>
            </ul>
        </form>
        <a href="login.php">Sudah memiliki akun?</a>
    </div>
</body>

</html>
