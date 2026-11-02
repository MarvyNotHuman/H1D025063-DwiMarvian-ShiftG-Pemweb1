<?php
$koneksi = mysqli_connect("localhost", "root", "", "modul_6");
if (!$koneksi) die("Koneksi database gagal");

function normalisasi_konten($konten) {
    $konten = str_replace(["\r\n", "\r"], "\n", $konten);
    $baris = array_map(function ($b) {
        return trim(preg_replace('/[ \t]+/', ' ', $b));
    }, explode("\n", $konten));
    $baris = array_filter($baris, 'strlen');
    return implode("\n", $baris);
}

function pecah_paragraf($konten) {
    $baris = preg_split('/\R+/', trim($konten));
    return array_values(array_filter(array_map('trim', $baris), 'strlen'));
}

function pecah_kalimat($paragraf) {
    $teks = trim(preg_replace('/\s+/', ' ', $paragraf));
    $bagian = preg_split('/(?<=\.)(?=\s|$)/', $teks, -1, PREG_SPLIT_NO_EMPTY);
    $hasil = [];
    foreach ($bagian as $b) {
        $b = trim($b);
        if (trim($b, '. ') !== '') $hasil[] = $b;
    }
    return $hasil;
}

function tampil_paragraf($konten) {
    return pecah_paragraf($konten);
}

function validasi_post($judul, $konten) {
    $judul = trim($judul);
    $konten = normalisasi_konten($konten);
    if ($judul === "") return "Judul tidak boleh kosong.";
    if (mb_strlen($judul) > 100) return "Judul maksimal 100 karakter.";
    if ($konten === "") return "Konten tidak boleh kosong.";
    if (mb_strlen($konten) > 1000) return "Konten maksimal 1000 karakter.";

    // Minimal 2 paragraf (dipisahkan Enter / baris baru)
    $paragraf = pecah_paragraf($konten);
    if (count($paragraf) < 2) {
        return "Konten harus berisi minimal 2 paragraf (pisahkan dengan Enter / baris baru).";
    }

    foreach ($paragraf as $i => $p) {
        $no = $i + 1;
        if (substr($p, -1) !== '.') {
            return "Paragraf ke-$no harus diakhiri dengan tanda titik (.).";
        }
        if (count(pecah_kalimat($p)) < 1) {
            return "Paragraf ke-$no harus berisi minimal 1 kalimat.";
        }
    }
    return "";
}
?>