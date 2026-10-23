<!DOCTYPE html>
<html>
<head>
    <title>Kalkulator Sederhana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            text-align: center;
            margin-top: 50px;
        }

        .kalkulator {
            background-color: white;
            width: 320px;
            margin: auto;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #aaa;
        }

        input, select, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            box-sizing: border-box;
        }

        button {
            background-color: #2878d0;
            color: white;
            border: none;
            cursor: pointer;
        }

        .hasil {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="kalkulator">
    <h2>Kalkulator Sederhana</h2>

    <form method="post">
        <input type="number" name="angka1"
               placeholder="Masukkan angka pertama"
               step="any" required>

        <select name="operator" required>
            <option value="+">Penjumlahan (+)</option>
            <option value="-">Pengurangan (-)</option>
            <option value="*">Perkalian (*)</option>
            <option value="/">Pembagian (/)</option>
        </select>

        <input type="number" name="angka2"
               placeholder="Masukkan angka kedua"
               step="any" required>

        <button type="submit" name="hitung">Hitung</button>
    </form>

    <div class="hasil">
        <?php
        if (isset($_POST['hitung'])) {
            $angka1 = (float) $_POST['angka1'];
            $angka2 = (float) $_POST['angka2'];
            $operator = $_POST['operator'];

            if ($operator == '+') {
                $hasil = $angka1 + $angka2;
            } elseif ($operator == '-') {
                $hasil = $angka1 - $angka2;
            } elseif ($operator == '*') {
                $hasil = $angka1 * $angka2;
            } elseif ($operator == '/') {
                if ($angka2 == 0) {
                    echo "Error: Tidak bisa membagi dengan nol.";
                    exit;
                }
                $hasil = $angka1 / $angka2;
            }

            echo "Hasil: " . $hasil;
        }
        ?>
    </div>
</div>

</body>
</html>