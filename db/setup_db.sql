CREATE DATABASE IF NOT EXISTS dendadb;
USE dendadb;

CREATE TABLE IF NOT EXISTS kategoriak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    izena VARCHAR(255) NOT NULL,
    laburpena TEXT
);

CREATE TABLE IF NOT EXISTS gitarrak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    izena VARCHAR(255) NOT NULL,
    deskribapena TEXT,
    prezioa DECIMAL(10, 2),
    irudia VARCHAR(255),
    kategoriak_ID INT,
    ofertas TINYINT(1) DEFAULT 0,
    novedades TINYINT(1) DEFAULT 0,
    descuento INT DEFAULT 0,
    FOREIGN KEY (kategoriak_ID) REFERENCES kategoriak(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS mezuak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mezua TEXT,
    izena VARCHAR(255),
    emaila VARCHAR(255),
    erantzunda TINYINT(1) DEFAULT 0
);

CREATE TABLE IF NOT EXISTS eskariak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    data DATETIME DEFAULT CURRENT_TIMESTAMP,
    izena VARCHAR(255),
    abizenak VARCHAR(255),
    helbidea VARCHAR(255),
    herria VARCHAR(255),
    postaKodea VARCHAR(20),
    probintzia VARCHAR(255),
    emaila VARCHAR(255)
);

CREATE TABLE IF NOT EXISTS eskaria_detaileak (
    id INT AUTO_INCREMENT PRIMARY KEY,
    eskaria_id INT NOT NULL,
    produktua_id INT NOT NULL,
    kopurua INT DEFAULT 1,
    FOREIGN KEY (eskaria_id) REFERENCES eskariak(id) ON DELETE CASCADE,
    FOREIGN KEY (produktua_id) REFERENCES gitarrak(id)
);
