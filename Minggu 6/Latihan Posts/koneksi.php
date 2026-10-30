<?php
$koneksi = mysqli_connect("localhost", "root", "", "modul_6");
if (!$koneksi) die("Koneksi database gagal");

function pecah_paragraf($konten) {
    $teks = trim(preg_replace('/\s+/', ' ', $konten));
    $bagian = preg_split('/(?<=\.)(?=\s|$)/', $teks, -1, PREG_SPLIT_NO_EMPTY);
    $hasil = [];
    foreach ($bagian as $b) {
        $b = trim($b);
        if (trim($b, '. ') !== '') $hasil[] = $b;
    }
    return $hasil;
}

function tampil_paragraf($konten) {
    $baris = preg_split('/\R+/', trim($konten));
    return array_values(array_filter(array_map('trim', $baris), 'strlen'));
}

function validasi_post($judul, $konten) {
    $judul = trim($judul);
    $konten = trim($konten);
    if ($judul === "") return "Judul tidak boleh kosong.";
    if (mb_strlen($judul) > 100) return "Judul maksimal 100 karakter.";
    if (mb_strlen($konten) > 1000) return "Konten maksimal 1000 karakter.";
    if (substr($konten, -1) !== '.') return "Konten harus diakhiri dengan tanda titik (.).";
    if (count(pecah_paragraf($konten)) < 2) {
        return "Konten harus berisi minimal 2 paragraf (dipisahkan tanda titik).";
    }
    return "";
}
?>
