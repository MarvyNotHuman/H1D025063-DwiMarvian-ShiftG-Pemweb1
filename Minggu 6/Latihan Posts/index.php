<?php
include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM posts ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head><title>Post News</title></head>
<body>
<div style="width:80%; margin:auto; border:1px solid black; padding:10px">
<h1>Post News Ter-Update!</h1>
<a href="tambah.php"><button>Tambah Post</button></a>

<?php while ($post = mysqli_fetch_assoc($data)) { ?>
    <h2><?php echo $post["id"]; ?>. <?php echo htmlspecialchars($post["judul"]); ?></h2>
    <a href="edit.php?id=<?php echo $post["id"]; ?>">Edit</a> |
    <a href="hapus.php?id=<?php echo $post["id"]; ?>" onclick="return confirm('Hapus post?')">Delete</a>
    <?php foreach (tampil_paragraf($post["konten"]) as $paragraf) { ?>
        <p><?php echo nl2br(htmlspecialchars($paragraf)); ?></p>
    <?php } ?>
<?php } ?>
</div>
</body>
</html>
