<?php
include "koneksi.php";
$id = (int) $_GET["id"];
$data = mysqli_query($koneksi, "SELECT * FROM posts WHERE id=$id");
$post = mysqli_fetch_assoc($data);
if (!$post) {
    header("Location: index.php");
    exit;
}

$error = "";
$judul_val = $post["judul"];
$konten_val = $post["konten"];

if (isset($_POST["update"])) {
    $judul_val = trim($_POST["judul"]);
    $konten_val = $_POST["konten"];
    $error = validasi_post($judul_val, $konten_val);

    if ($error === "") {
        $judul = mysqli_real_escape_string($koneksi, $judul_val);
        $konten = mysqli_real_escape_string($koneksi, trim($konten_val));
        mysqli_query($koneksi, "UPDATE posts SET judul='$judul', konten='$konten' WHERE id=$id");
        header("Location: index.php");
        exit;
    }
}
?>
<h1>Edit Post Berita!</h1>
<button><a href="index.php" style="color: black; text-decoration: none;">Batal</a></button>
<?php if ($error) { ?><p style="color:red"><?php echo htmlspecialchars($error); ?></p><?php } ?>
<form method="post">
    <p>Judul<br><input type="text" name="judul" maxlength="100" value="<?php echo htmlspecialchars($judul_val); ?>" required></p>
    <p>Konten (Minimal 2 paragraf)<br><textarea name="konten" rows="10" cols="40" maxlength="1000" required><?php echo htmlspecialchars($konten_val); ?></textarea></p>
    <button name="update">Update</button>
</form>
