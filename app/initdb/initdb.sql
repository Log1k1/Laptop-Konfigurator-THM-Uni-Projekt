-- ============================
-- Tabelle: users
-- ============================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,

    -- Persönliche Daten
    vorname VARCHAR(255) NOT NULL,
    nachname VARCHAR(255) NOT NULL,
    strasse VARCHAR(255) NOT NULL,
    plz VARCHAR(20) NOT NULL,
    ort VARCHAR(255) NOT NULL,
    land VARCHAR(255) NOT NULL,

    -- Login-Daten
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,

    -- Rollen & Sicherheit
    role ENUM('user', 'admin') DEFAULT 'user',
    email_verified TINYINT(1) DEFAULT 0,
    verification_token VARCHAR(255) DEFAULT NULL,

    -- Passwort-Reset
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL,

    -- Zeitstempel
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);


-- ============================
-- Datenbank erstellen
-- ============================
CREATE DATABASE IF NOT EXISTS laptop_konfigurator
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE laptop_konfigurator;

-- ============================
-- Tabelle: laptop_types
-- ============================
CREATE TABLE laptop_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    model_file VARCHAR(255),
    price DECIMAL(10,2)
);

INSERT INTO laptop_types (id, name, model_file, price) VALUES
(1, 'Office', 'office.glb', 70.00),
(2, 'Gaming', 'gaming.glb', 100.00);

-- ============================
-- Tabelle: display_sizes
-- ============================
CREATE TABLE display_sizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    size INT,
    price INT
);

INSERT INTO display_sizes (id, size, price) VALUES
(13, 13, 100),
(15, 15, 150),
(17, 17, 200);

-- ============================
-- Tabelle: cpus
-- ============================
CREATE TABLE cpus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategorie VARCHAR(255),
    hersteller VARCHAR(255),
    name VARCHAR(255),
    basis_takt_ghz DECIMAL(4,2),
    max_takt_ghz DECIMAL(4,2),
    kerne INT,
    threads INT,
    tdp_watt VARCHAR(50),
    max_temp_c INT,
    igpu VARCHAR(255),
    memory_typ VARCHAR(255),
    max_memory VARCHAR(255),
    preis_euro INT
);

INSERT INTO cpus VALUES
(1,'Niedrig','Intel','Core i3-12100F',3.30,4.30,4,8,'58',95,'-','DDR4/DDR5','128 GB',95),
(2,'Niedrig','Intel','Core i3-13100',3.40,4.50,4,8,'60',95,'UHD','DDR4/DDR5','128 GB',120),
(3,'Niedrig','Intel','Pentium Gold G7400',3.70,3.70,2,4,'46',95,'UHD','DDR4/DDR5','128 GB',75),
(4,'Niedrig','AMD','Ryzen 3 4100',3.80,4.00,4,8,'65',95,'-','DDR4','128 GB',85),
(5,'Niedrig','AMD','Athlon 3000G',3.50,3.50,2,4,'35',90,'Radeon','DDR4','64 GB',65),
(6,'Mittel','AMD','Ryzen 5 5500',3.60,4.20,6,12,'65',95,'-','DDR4/DDR5','128 GB',110),
(7,'Mittel','Intel','Core i5-13400',2.50,4.60,10,16,'65',100,'UHD','DDR4/DDR5','128 GB',210),
(8,'Mittel','Intel','Core i5-13600K',2.60,5.10,14,20,'125',100,'UHD','DDR5','128 GB',320),
(9,'Mittel','Intel','Core i7-13700',2.10,5.20,16,24,'65',100,'UHD','DDR5','128 GB',360),
(10,'Mittel','AMD','Ryzen 5 5600',3.50,4.40,6,12,'65',95,'-','DDR4/DDR5','128 GB',140),
(11,'Mittel','AMD','Ryzen 7 5700X',3.40,4.60,8,16,'65',95,'-','DDR4/DDR5','128 GB',190),
(12,'Mittel','AMD','Ryzen 7 7700',3.80,5.30,8,16,'65',95,'-','DDR5','128 GB',300),
(13,'Hochklassig','Intel','Core i7-14700K',3.40,5.60,20,28,'125',100,'UHD','DDR5','128 GB',420),
(14,'Hochklassig','Intel','Core i9-14900K',3.20,6.00,24,32,'125',100,'UHD','DDR5','128 GB',650),
(15,'Hochklassig','Intel','Core i9-14900HX',3.20,5.80,24,32,'55-157',100,'UHD','DDR5','128 GB',650),
(16,'Hochklassig','AMD','Ryzen 7 7800X3D',4.20,5.00,8,16,'120',95,'-','DDR5','128 GB',380),
(17,'Hochklassig','AMD','Ryzen 9 7900X3D',4.40,5.60,12,24,'120',95,'-','DDR5','128 GB',480),
(18,'Hochklassig','AMD','Ryzen 9 7950X3D',4.20,5.70,16,32,'120',95,'-','DDR5','128 GB',650),
(19,'Top-Notch','AMD','Threadripper PRO 7995WX',2.50,5.10,96,192,'360',95,'-','DDR5-ECC','2 TB+',10000),
(20,'Top-Notch','Intel','Xeon W9-3495X',2.00,4.00,56,112,'320',85,'-','DDR5-ECC','2 TB+',6000);

-- ============================
-- Tabelle: ram_options
-- ============================
CREATE TABLE ram_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kapazitaet VARCHAR(50),
    modell VARCHAR(255),
    taktfrequenz VARCHAR(255),
    spannung VARCHAR(50),
    formfaktor VARCHAR(50),
    pins INT,
    preis INT
);

INSERT INTO ram_options VALUES
(5,'8GB','Crucial DDR4 SO-DIMM','2400-3200MHz','1.2V','SO-DIMM',260,30),
(6,'16GB','Kingston ValueRAM DDR4','2666-3200MHz','1.2V','SO-DIMM',260,55),
(7,'32GB','Crucial DDR4 SO-DIMM','2666-3200MHz','1.2V','SO-DIMM',260,95),
(8,'8GB','Samsung DDR5 OEM','4800MHz','1.1V','SO-DIMM',262,35),
(9,'16GB','G.SKILL Ripjaws DDR5','4800-5600MHz','1.1V','SO-DIMM',262,70),
(10,'32GB','Crucial/G.SKILL DDR5','4800-5600MHz','1.1V','SO-DIMM',262,130);

-- ============================
-- Tabelle: storage_options
-- ============================
CREATE TABLE storage_options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    size INT,
    price INT,
    modell VARCHAR(255),
    typ VARCHAR(255),
    lesen VARCHAR(255),
    schreiben VARCHAR(255),
    formfaktor VARCHAR(255),
    tbw VARCHAR(255)
);

INSERT INTO storage_options VALUES
(1,256,66,'Samsung CM871a','SATA III','540 MB/s','520 MB/s','2.5"','150 TBW'),
(2,512,129,'Samsung PM981','NVMe PCIe 3.0','3000 MB/s','1800 MB/s','M.2 2280','300 TBW'),
(3,1024,130,'Samsung 870 EVO','SATA III','560 MB/s','530 MB/s','2.5"','600 TBW'),
(4,2048,150,'Samsung 870 EVO','SATA III','560 MB/s','530 MB/s','2.5"','1200 TBW');

-- ============================
-- Tabelle: gpus
-- ============================
CREATE TABLE gpus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    price INT,
    manufacturing_process VARCHAR(255),
    grundfrequenz VARCHAR(255),
    speicher_typ VARCHAR(255),
    speicher_frequenz VARCHAR(255),
    kerne INT,
    leistungsaufnahme INT,
    speicherkapazitaet VARCHAR(255),
    speicherbus VARCHAR(255)
);

INSERT INTO gpus VALUES
(1,'Keine',0,NULL,NULL,NULL,NULL,NULL,NULL,NULL,NULL),
(2,'RTX 3050',200,'8 nm','1237 MHz','GDDR6','1500 MHz',2560,85,'4 GB','128-bit'),
(3,'RTX 4060',350,'4 nm','1470 MHz','GDDR6','16000 MHz',3072,125,'8 GB','128-bit'),
(4,'RTX 4070',500,'4 nm','1230 MHz','GDDR6','16000 MHz',4608,125,'8 GB','128-bit');

-- ============================
-- Tabelle: colors
-- ============================
CREATE TABLE colors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    hex VARCHAR(20),
    price INT
);

INSERT INTO colors VALUES
(1,'Schwarz','#000000',0),
(2,'Silber','#C0C0C0',0),
(3,'Weiß','#FFFFFF',0),
(4,'Rot','#FF0000',0),
(5,'Blau','#0000FF',0),
(6,'Grün','#00FF00',0),
(7,'Gold','#FFD700',0),
(8,'Grau','#808080',0),
(9,'Pink','#FFC0CB',0),
(10,'Orange','#FFA500',0),
(11,'Gelb','#FFFF00',0),
(12,'Lila','#800080',0),
(13,'Türkis','#40E0D0',0),
(14,'Braun','#854513',0),
(15,'Champagner','#F7E7CE',0),
(16,'Space Grey','#4A4A4A',0),
(17,'Midnight Blue','#191970',0),
(18,'Mint','#98FF98',0),
(19,'Bordeaux','#800020',0),
(20,'Titan','#B0B0B0',0);

-- ============================
-- Tabelle: operating_systems
-- ============================
CREATE TABLE operating_systems (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    price INT
);

INSERT INTO operating_systems VALUES
(1,'Ohne OS',0),
(2,'Windows 10',50),
(3,'Windows 11',80),
(4,'Linux',0);
CREATE TABLE configurations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    laptop_type_id INT NOT NULL,
    display_id INT NOT NULL,
    cpu_id INT NOT NULL,
    color_id INT NOT NULL,
    ram_id INT NOT NULL,
    storage_id INT NOT NULL,
    gpu_id INT NOT NULL,
    os_id INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ============================
-- Tabelle: discount_codes
-- ============================
CREATE TABLE discount_codes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(100) NOT NULL UNIQUE,
    discount_percent TINYINT UNSIGNED NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1
);

INSERT INTO discount_codes (code, discount_percent, is_active) VALUES
('10Weg', 10, 1),
('50Weg', 50, 1),
('Geschenkt', 100, 1);

-- ============================
-- Tabelle: offer_pc_profiles
-- ============================
CREATE TABLE offer_pc_profiles (
    offer_key VARCHAR(120) PRIMARY KEY,
    laptop_type_id INT NOT NULL,
    display_id INT NOT NULL,
    cpu_id INT NOT NULL,
    color_id INT NOT NULL,
    ram_id INT NOT NULL,
    storage_id INT NOT NULL,
    gpu_id INT NOT NULL,
    os_id INT NOT NULL,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (laptop_type_id) REFERENCES laptop_types(id),
    FOREIGN KEY (display_id) REFERENCES display_sizes(id),
    FOREIGN KEY (cpu_id) REFERENCES cpus(id),
    FOREIGN KEY (color_id) REFERENCES colors(id),
    FOREIGN KEY (ram_id) REFERENCES ram_options(id),
    FOREIGN KEY (storage_id) REFERENCES storage_options(id),
    FOREIGN KEY (gpu_id) REFERENCES gpus(id),
    FOREIGN KEY (os_id) REFERENCES operating_systems(id)
);

INSERT INTO offer_pc_profiles (
    offer_key,
    laptop_type_id,
    display_id,
    cpu_id,
    color_id,
    ram_id,
    storage_id,
    gpu_id,
    os_id
) VALUES
('student-basic', 1, 13, 2, 1, 5, 1, 1, 3),
('developer', 2, 15, 12, 1, 9, 2, 2, 4),
('creative', 2, 15, 13, 1, 10, 3, 3, 3),
('office-starter', 1, 13, 2, 1, 5, 1, 1, 3),
('office-plus', 1, 15, 7, 1, 6, 2, 1, 3),
('office-pro', 1, 17, 9, 1, 7, 3, 1, 3),
('gaming-starter', 2, 15, 12, 1, 9, 2, 2, 3),
('gaming-plus', 2, 15, 13, 1, 9, 3, 3, 3),
('gaming-pro', 2, 17, 14, 1, 10, 4, 4, 3);
