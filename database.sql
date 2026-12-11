CREATE DATABASE IF NOT EXISTS sinma;

USE sinma;

CREATE TABLE mahasiswa (
    nim VARCHAR(20) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    program_studi VARCHAR(100) NOT NULL
);

CREATE TABLE nilai (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL,
    nilai_tugas DECIMAL(5,2) NOT NULL,
    nilai_uts DECIMAL(5,2) NOT NULL,
    nilai_uas DECIMAL(5,2) NOT NULL,
    nilai_akhir DECIMAL(5,2),
    grade VARCHAR(2),
    status VARCHAR(20),
    FOREIGN KEY (nim) REFERENCES mahasiswa(nim)
);