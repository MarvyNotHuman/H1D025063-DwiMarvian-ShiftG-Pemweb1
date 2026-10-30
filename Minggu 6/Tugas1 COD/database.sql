CREATE DATABASE IF NOT EXISTS modul_6;
USE modul_6;

CREATE TABLE IF NOT EXISTS barang (
    id INT(11) PRIMARY KEY,
    nama VARCHAR(100),
    harga INT(11)
);

CREATE TABLE IF NOT EXISTS pembeli (
    id INT(11) PRIMARY KEY,
    nama VARCHAR(100),
    nomor_hp VARCHAR(20),
    alamat VARCHAR(100)
);

CREATE TABLE IF NOT EXISTS kurir (
    id INT(11) PRIMARY KEY,
    nama VARCHAR(100),
    nomor_hp VARCHAR(20)
);
/*contoh insert
INSERT INTO barang VALUES
(1, 'Gergaji', 15000), (2, 'Pulpen', 4000), (3, 'Laptop', 65000000);

INSERT INTO pembeli VALUES
(1, 'Muflih', '081234567801', 'Purwokerto'),
(2, 'Remi', '081234567802', 'Purbalingga'),
(3, 'Anin', '081234567803', 'Banyumas');

INSERT INTO kurir VALUES
(1, 'Althaaf', '081234567811'),
(2, 'Irsyad', '081234567812'),
(3, 'Ilhan', '081234567813');
*/