-- =============================================================
-- DATABASE PROJECT BAB 5 CODEIGNITER 4
-- Nama: Devi Himawan Puspita
-- NIM : 32602400013
-- =============================================================

CREATE DATABASE IF NOT EXISTS db_kampus
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE db_kampus;

DROP TABLE IF EXISTS tb_mahasiswa;

CREATE TABLE tb_mahasiswa (
    nim VARCHAR(20) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    prodi VARCHAR(100) NOT NULL,
    universitas VARCHAR(150) NOT NULL,
    nomor_handphone VARCHAR(20) NOT NULL,
    PRIMARY KEY (nim)
) ENGINE=InnoDB
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

INSERT INTO tb_mahasiswa (
    nim,
    nama,
    prodi,
    universitas,
    nomor_handphone
) VALUES (
    '32602400013',
    'Devi Himawan Puspita',
    'Teknik Informatika',
    'Universitas Islam Sultan Agung',
    '081190007676' 
);
