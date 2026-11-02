<?php
include "koneksi.php";
$id = (int) ($_GET["id"] ?? 0);
mysqli_query($koneksi, "DELETE FROM Posts WHERE id=$id");
header("Location: index.php");
exit;
?>
