<?php
include "koneksi.php";

if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];
    mysqli_query($koneksi, "DELETE FROM kurir WHERE id='$id'");
    header("Location: kurir.php");
}

if (isset($_POST["simpan"])) {
    $id = $_POST["id"];
    $nama = mysqli_real_escape_string($koneksi, $_POST["nama"]);
    $nomor_hp = mysqli_real_escape_string($koneksi, $_POST["nomor_hp"]);
    if ($_POST["edit_id"] != "") {
        $edit_id = $_POST["edit_id"];
        mysqli_query($koneksi, "UPDATE kurir SET nama='$nama', nomor_hp='$nomor_hp' WHERE id='$edit_id'");
    } else {
        mysqli_query($koneksi, "INSERT INTO kurir (id, nama, nomor_hp) VALUES ('$id', '$nama', '$nomor_hp')");
    }
    header("Location: kurir.php");
}

$edit = null;
if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $hasil_edit = mysqli_query($koneksi, "SELECT * FROM kurir WHERE id='$id'");
    $edit = mysqli_fetch_assoc($hasil_edit);
}

$data = mysqli_query($koneksi, "SELECT * FROM kurir ORDER BY id");
?>
<h1>Data Kurir</h1>
<button><a href="index.php" style="color: black; text-decoration: none;">Kembali ke Dashboard</a></button>

<h3>Tambah / Edit Kurir</h3>
<form method="post">
    <input type="hidden" name="edit_id" value="<?php echo $edit["id"] ?? ""; ?>">
    <p>ID<br><input type="number" name="id" value="<?php echo $edit["id"] ?? ""; ?>" required></p>
    <p>Nama Kurir<br><input type="text" name="nama" value="<?php echo htmlspecialchars($edit["nama"] ?? ""); ?>" required></p>
    <p>Nomor HP<br><input type="number" name="nomor_hp" value="<?php echo htmlspecialchars($edit["nomor_hp"] ?? ""); ?>" required></p>
    <button name="simpan">Simpan</button>
</form>

<h3>Daftar Kurir</h3>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama Kurir</th><th>Nomor HP</th><th>Aksi</th></tr>
<?php while ($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo htmlspecialchars($row["nama"]); ?></td><td><?php echo htmlspecialchars($row["nomor_hp"]); ?></td>
    <td>
        <a href="kurir.php?edit=<?php echo $row["id"]; ?>" style="color: black; text-decoration: none;">Edit</a> |
        <a href="kurir.php?hapus=<?php echo $row["id"]; ?>" style="color: black; text-decoration: none;">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>