CREATE DATABASE IF NOT EXISTS yemekhane CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE yemekhane;
SET NAMES utf8mb4;

CREATE TABLE ogrenci (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ogrenci_no VARCHAR(20) NOT NULL UNIQUE,
    sifre_hash VARCHAR(255) NOT NULL,
    yonetici TINYINT(1) NOT NULL DEFAULT 0
);

CREATE TABLE yemek (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad VARCHAR(100) NOT NULL UNIQUE
);

-- Bir günde sunulan bir yemek
CREATE TABLE menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tarih DATE NOT NULL,
    yemek_id INT NOT NULL,
    UNIQUE (tarih, yemek_id),
    FOREIGN KEY (yemek_id) REFERENCES yemek(id)
);

CREATE TABLE puan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ogrenci_id INT NOT NULL,
    menu_id INT NOT NULL,
    deger TINYINT NOT NULL CHECK (deger BETWEEN 1 AND 5),
    UNIQUE (ogrenci_id, menu_id),   -- bir öğrenci, bir servise tek puan
    FOREIGN KEY (ogrenci_id) REFERENCES ogrenci(id),
    FOREIGN KEY (menu_id) REFERENCES menu(id)
);

INSERT INTO yemek (id, ad) VALUES
(1, 'Mercimek çorbası'), (2, 'Tavuk sote'), (3, 'Pilav'),
(4, 'Ezogelin'), (5, 'Kuru fasulye');

INSERT INTO menu (tarih, yemek_id) VALUES
('2026-12-21', 1), ('2026-12-21', 2), ('2026-12-21', 3),
('2026-12-22', 4), ('2026-12-22', 5), ('2026-12-22', 3);
INSERT INTO yemek (id, ad) VALUES
(6, 'Domates çorbası'), (7, 'İzmir köfte'), (8, 'Makarna'),
(9, 'Yayla çorbası'), (10, 'Nohut yemeği'),
(11, 'Tarhana çorbası'), (12, 'Fırın tavuk'), (13, 'Bulgur pilavı');

INSERT INTO menu (tarih, yemek_id) VALUES
('2026-12-23', 6), ('2026-12-23', 7), ('2026-12-23', 8),
('2026-12-24', 9), ('2026-12-24', 10), ('2026-12-24', 3),
('2026-12-25', 11), ('2026-12-25', 12), ('2026-12-25', 13);
