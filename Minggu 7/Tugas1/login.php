<?php
session_start();

$users = [
    "admin" => "admin123",
    "andi"  => "andi123",
    "bunga" => "bunga321",
    "marvy" => "marvy123",
];

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$pesan = "";

if (isset($_GET['pesan']) && $_GET['pesan'] == "timeout") {
    $pesan = "Waktu 10 detik habis, Anda otomatis keluar. Silakan login kembali.";
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($users[$username]) && $users[$username] === $password) {
        $_SESSION['username']   = $username;
        $_SESSION['login_time'] = time();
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
    <title>Login Form</title>
</head>

<body>
    <h1>Halaman Login</h1>
    <?php if ($pesan != "") echo "<p style='color:red'>" . htmlspecialchars($pesan) . "</p>"; ?>
    <form method="POST" action="">
        <table>
            <tr>
                <td>Username</td>
                <td><input type="text" name="username"></td>
            </tr>
            <tr>
                <td>Password</td>
                <td><input type="password" name="password"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="submit" name="login" value="Login"></td>
            </tr>
        </table>
    </form>
</body>

</html>
