CREATE DATABASE IF NOT EXISTS sahin CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sahin;
SET NAMES utf8mb4;

CREATE TABLE uyeler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ogrenci_no VARCHAR(20) NOT NULL UNIQUE,
    sifre VARCHAR(255) NOT NULL,
    yonetici TINYINT NOT NULL DEFAULT 0
);
CREATE TABLE yemekler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ad VARCHAR(100) NOT NULL UNIQUE
);
CREATE TABLE puanlar (
    id INT AUTO_INCREMENT PRIMARY KEY,
    uye_id INT NOT NULL,
    yemek_id INT NOT NULL,
    puan TINYINT NOT NULL CHECK (puan BETWEEN 1 AND 5),
    UNIQUE (uye_id, yemek_id),
    FOREIGN KEY (uye_id) REFERENCES uyeler(id),
    FOREIGN KEY (yemek_id) REFERENCES yemekler(id)
);
-- Hangi gün hangi yemek çıkıyor
CREATE TABLE menuler (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tarih DATE NOT NULL,
    yemek_id INT NOT NULL,
    UNIQUE (tarih, yemek_id),
    FOREIGN KEY (yemek_id) REFERENCES yemekler(id)
);
-- SESSION kayıtları (Vercel'de dosya oturumu güvenilir değil)
CREATE TABLE oturumlar (
    id VARCHAR(128) PRIMARY KEY,
    veri TEXT NOT NULL,
    zaman INT NOT NULL
);

INSERT INTO yemekler (id, ad) VALUES
(1,'Mercimek çorbası'),(2,'Tavuk sote'),(3,'Pilav'),(4,'Ezogelin'),(5,'Kuru fasulye'),
(6,'Domates çorbası'),(7,'İzmir köfte'),(8,'Makarna'),(9,'Yayla çorbası'),(10,'Nohut yemeği'),
(11,'Tarhana çorbası'),(12,'Fırın tavuk'),(13,'Bulgur pilavı');

INSERT INTO menuler (tarih, yemek_id) VALUES
('2026-12-21',1),('2026-12-21',2),('2026-12-21',3),
('2026-12-22',4),('2026-12-22',5),('2026-12-22',3),
('2026-12-23',6),('2026-12-23',7),('2026-12-23',8),
('2026-12-24',9),('2026-12-24',10),('2026-12-24',3),
('2026-12-25',11),('2026-12-25',12),('2026-12-25',13);
