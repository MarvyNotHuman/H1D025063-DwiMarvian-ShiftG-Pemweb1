<?php
include "koneksi.php";

if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];
    mysqli_query($koneksi, "DELETE FROM barang WHERE id='$id'");
    header("Location: barang.php");
}

if (isset($_POST["simpan"])) {
    $id = $_POST["id"];
    $nama = mysqli_real_escape_string($koneksi, $_POST["nama"]);
    $harga = mysqli_real_escape_string($koneksi, $_POST["harga"]);
    if ($_POST["edit_id"] != "") {
        $edit_id = $_POST["edit_id"];
        mysqli_query($koneksi, "UPDATE barang SET nama='$nama', harga='$harga' WHERE id='$edit_id'");
    } else {
        mysqli_query($koneksi, "INSERT INTO barang (id, nama, harga) VALUES ('$id', '$nama', '$harga')");
    }
    header("Location: barang.php");
}

$edit = null;
if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $hasil_edit = mysqli_query($koneksi, "SELECT * FROM barang WHERE id='$id'");
    $edit = mysqli_fetch_assoc($hasil_edit);
}

$data = mysqli_query($koneksi, "SELECT * FROM barang ORDER BY id");
?>
<h1>Data Barang</h1>
<button><a href="index.php" style="color: black;  text-decoration: none;">Kembali ke Dashboard</a></button>

<h3>Tambah / Edit Barang</h3>
<form method="post">
    <input type="hidden" name="edit_id" value="<?php echo $edit["id"] ?? ""; ?>">
    <p>ID<br><input type="number" name="id" value="<?php echo $edit["id"] ?? ""; ?>" required></p>
    <p>Nama Barang<br><input type="text" name="nama" value="<?php echo htmlspecialchars($edit["nama"] ?? ""); ?>" required></p>
    <p>Harga<br><input type="number" name="harga" value="<?php echo htmlspecialchars($edit["harga"] ?? ""); ?>" required></p>
    <button name="simpan">Simpan</button>
</form>

<h3>Daftar Barang</h3>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama Barang</th><th>Harga</th><th>Aksi</th></tr>
<?php while ($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo htmlspecialchars($row["nama"]); ?></td><td><?php echo htmlspecialchars($row["harga"]); ?></td>
    <td>
        <a href="barang.php?edit=<?php echo $row["id"]; ?>" style="color: black; text-decoration: none;">Edit</a> |
        <a href="barang.php?hapus=<?php echo $row["id"]; ?>" style="color: black; text-decoration: none;">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>