<!DOCTYPE html>
<html>
<head>
    <title>Hasil</title>
</head>
<body>

    <h2>Kalkulator Sederhana</h2>

    <?php
    if (isset($_POST['angka1']) && isset($_POST['angka2'])) {
        $angka1 = (float) $_POST['angka1'];
        $angka2 = (float) $_POST['angka2'];
        $operasi = $_POST['operasi'];

        if ($operasi == "tambah") {
            $simbol = "+";
            $hasil = $angka1 + $angka2;
        } elseif ($operasi == "kurang") {
            $simbol = "-";
            $hasil = $angka1 - $angka2;
        } elseif ($operasi == "kali") {
            $simbol = "×";
            $hasil = $angka1 * $angka2;
        } elseif ($operasi == "bagi") {
            $simbol = "÷";
            if ($angka2 != 0) {
                $hasil = $angka1 / $angka2;
            } else {
                $hasil = "Tidak dapat dibagi dengan 0";
            }
        } else {
            $hasil = "Operasi tidak valid";
        }

        echo "<h3>Hasil Perhitungan</h3>";
        if (isset($simbol)) {
            echo $angka1 . " " . $simbol . " " . $angka2 . "<br>";
        }
        echo "Hasil: " . $hasil;
    }
    ?>

    <br><br>
    <a href="kalkulator.html">
        <button type="button">Kembali</button>
    </a>

</body>
</html>
