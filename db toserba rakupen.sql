CREATE DATABASE toserba_rakupen
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE toserba_rakupen;

CREATE TABLE barang (
    id      INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama   VARCHAR(150) NOT NULL,
    penyuplai VARCHAR(100) NOT NULL,
    pembeli   SMALLINT UNSIGNED NOT NULL,
    stok    INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (id)
);

INSERT INTO barang (nama, penyuplai, pembeli, stok)
VALUES ('Strawberry Merah Vonwacq', 'Dr Primitive', 20, 100),
('Pisang Kuning Dr Primitive', 'Dr Primitive', 13, 20),
('Kue Baking khas Genius Society', 'Ruan Mei', 81, 90),
('Sepatu Terbang Asat Pramad', 'Asat Pramad', 1, 4),
('Kopi kustom Himeko', 'Himeko', 1, 10),
('Topeng bekas Masked Fool', 'Aha', 71, 90);

SELECT * FROM barang;
