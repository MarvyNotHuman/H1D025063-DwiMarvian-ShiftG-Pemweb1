<?php
session_start();
$batas = 10;

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (time() - $_SESSION['login_time'] >= $batas) {
    header("Location: logout.php?pesan=timeout");
    exit;
}

$sisa = $batas - (time() - $_SESSION['login_time']);
header("Refresh: $sisa; url=logout.php?pesan=timeout");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <title>Halaman Utama</title>
</head>

<body>
    <h1>Hallo <?php echo htmlspecialchars($_SESSION['username']); ?>,</h1>
    <h3>Selamat datang di Halaman Utama!</h3>
    <p>Anda akan otomatis keluar dalam <span id="hitung"><?php echo $sisa; ?></span> detik...</p>
    <button><a href="logout.php" style="color: black; text-decoration: none;">Logout</a></button>


    <script>
        var detik = <?php echo $sisa; ?>;
        var el = document.getElementById("hitung");
        setInterval(function () {
            if (detik > 0) { detik--; el.textContent = detik; }
        }, 1000);
    </script>
</body>

</html>
