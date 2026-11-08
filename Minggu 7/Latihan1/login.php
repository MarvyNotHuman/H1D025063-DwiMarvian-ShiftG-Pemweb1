<?php
session_start();
require 'koneksi.php';

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM user WHERE username = ? AND password = ?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $password);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($hasil)) {
        $_SESSION['id']       = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['password'] = $row['password'];
        header("Location: index.php");
        exit;
    } else {
        $pesan = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Login</title>
</head>

<body>
    <div style="border:1px solid black; display:inline-block; padding:5px;">
        <h1>Halaman Login User yang Terdaftar!</h1>
        <?php if ($pesan != "") echo "<p style='color:red'>" . htmlspecialchars($pesan) . "</p>"; ?>
        <form method="POST" action="">
            <ul>
                <li>Username <input type="text" name="username"></li>
                <li>Password <input type="password" name="password"></li>
                <li><input type="submit" name="login" value="Login!"></li>
            </ul>
        </form>
        <a href="register.php">Buat akun baru!</a>
    </div>
</body>

</html>
