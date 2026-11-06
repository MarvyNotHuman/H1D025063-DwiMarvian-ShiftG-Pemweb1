<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <title>Index</title>
</head>

<body>
    <div style="border:1px solid black; padding:5px;">
        <h1>Hallo <?php echo htmlspecialchars($_SESSION['username']); ?> &#128075;,</h1>
        <h3>Selamat Datang Di Halaman Latihan Belajar Session dan User Authenthication!</h3>
        <p>Password anda adalah : <?php echo htmlspecialchars($_SESSION['password']); ?></p>
        <a href="logout.php">Logout</a>
    </div>
</body>

</html>
