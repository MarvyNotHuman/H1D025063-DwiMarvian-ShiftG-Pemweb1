<?php
include "koneksi.php";

$error = "";
$judul_val = "";
$konten_val = "";

if (isset($_POST["tambah"])) {
    $judul_val = trim($_POST["judul"]);
    $konten_val = $_POST["konten"];
    $error = validasi_post($judul_val, $konten_val);

    if ($error === "") {
        $judul = mysqli_real_escape_string($koneksi, $judul_val);
        $konten = mysqli_real_escape_string($koneksi, trim($konten_val));
        mysqli_query($koneksi, "INSERT INTO posts (judul, konten) VALUES ('$judul', '$konten')");
        header("Location: index.php");
        exit;
    }
}
?>
<h1>Tambah Post Berita!</h1>
<button><a href="index.php" style="color: black; text-decoration: none;">Batal</a></button>
<?php if ($error) { ?><p style="color:red"><?php echo htmlspecialchars($error); ?></p><?php } ?>
<form method="post">
    <p>Judul<br><input type="text" name="judul" maxlength="100" value="<?php echo htmlspecialchars($judul_val); ?>" required></p>
    <p>Konten minimal 2 paragraf<br><textarea name="konten" rows="10" cols="40" maxlength="1000" required><?php echo htmlspecialchars($konten_val); ?></textarea></p>
    <button name="tambah">Tambah</button>
</form>
