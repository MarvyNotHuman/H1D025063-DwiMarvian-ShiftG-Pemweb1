<?php
include "koneksi.php";

if (isset($_GET["hapus"])) {
    $id = $_GET["hapus"];
    mysqli_query($koneksi, "DELETE FROM pembeli WHERE id='$id'");
    header("Location: pembeli.php");
}

if (isset($_POST["simpan"])) {
    $id = $_POST["id"];
    $nama = mysqli_real_escape_string($koneksi, $_POST["nama"]);
    $nomor_hp = mysqli_real_escape_string($koneksi, $_POST["nomor_hp"]);
    $alamat = mysqli_real_escape_string($koneksi, $_POST["alamat"]);
    if ($_POST["edit_id"] != "") {
        $edit_id = $_POST["edit_id"];
        mysqli_query($koneksi, "UPDATE pembeli SET nama='$nama', nomor_hp='$nomor_hp', alamat='$alamat' WHERE id='$edit_id'");
    } else {
        mysqli_query($koneksi, "INSERT INTO pembeli (id, nama, nomor_hp, alamat) VALUES ('$id', '$nama', '$nomor_hp', '$alamat')");
    }
    header("Location: pembeli.php");
}

$edit = null;
if (isset($_GET["edit"])) {
    $id = $_GET["edit"];
    $hasil_edit = mysqli_query($koneksi, "SELECT * FROM pembeli WHERE id='$id'");
    $edit = mysqli_fetch_assoc($hasil_edit);
}

$data = mysqli_query($koneksi, "SELECT * FROM pembeli ORDER BY id");
?>
<h1>Data Pembeli</h1>
<button><a href="index.php" style="color: black; text-decoration: none;">Kembali ke Dashboard</a></button>

<h3>Tambah / Edit Pembeli</h3>
<form method="post">
    <input type="hidden" name="edit_id" value="<?php echo $edit["id"] ?? ""; ?>">
    <p>ID<br><input type="number" name="id" value="<?php echo $edit["id"] ?? ""; ?>" required></p>
    <p>Nama Pembeli<br><input type="text" name="nama" value="<?php echo htmlspecialchars($edit["nama"] ?? ""); ?>" required></p>
    <p>Nomor HP<br><input type="number" name="nomor_hp" value="<?php echo htmlspecialchars($edit["nomor_hp"] ?? ""); ?>" required></p>
    <p>Alamat<br><input type="text" name="alamat" value="<?php echo htmlspecialchars($edit["alamat"] ?? ""); ?>" required></p>
    <button name="simpan">Simpan</button>
</form>

<h3>Daftar Pembeli</h3>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama Pembeli</th><th>Nomor HP</th><th>Alamat</th><th>Aksi</th></tr>
<?php while ($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo htmlspecialchars($row["nama"]); ?></td><td><?php echo htmlspecialchars($row["nomor_hp"]); ?></td><td><?php echo htmlspecialchars($row["alamat"]); ?></td>
    <td>
        <a href="pembeli.php?edit=<?php echo $row["id"]; ?>" style="color: black; text-decoration: none;">Edit</a> |
        <a href="pembeli.php?hapus=<?php echo $row["id"]; ?>" style="color: black; text-decoration: none;">Hapus</a>
    </td>
</tr>
<?php } ?>
</table>