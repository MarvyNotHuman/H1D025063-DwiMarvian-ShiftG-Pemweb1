<?php
include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT barang.id, barang.nama AS nama_barang,
pembeli.nama AS nama_pembeli, kurir.nama AS nama_kurir
FROM barang
LEFT JOIN pembeli ON barang.id = pembeli.id
LEFT JOIN kurir ON barang.id = kurir.id");
?>
<h1>Menampilkan Data dari Database!</h1>
<p>
<button><a href="barang.php" style="color: black; text-decoration: none;">Data Barang</a></button>
<button><a href="pembeli.php" style="color: black; text-decoration: none;">Data Pembeli</a></button>
<button><a href="kurir.php" style="color: black; text-decoration: none;">Data Kurir</a></button>
</p>
<table border="1" cellpadding="5">
<tr><th>ID</th><th>Nama Barang</th><th>Nama Pembeli</th><th>Nama Kurir</th></tr>
<?php while ($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?php echo $row["id"]; ?></td>
    <td><?php echo htmlspecialchars($row["nama_barang"]); ?></td>
    <td><?php echo htmlspecialchars($row["nama_pembeli"] ?? "-"); ?></td>
    <td><?php echo htmlspecialchars($row["nama_kurir"] ?? "-"); ?></td>
</tr>
<?php } ?>
</table>