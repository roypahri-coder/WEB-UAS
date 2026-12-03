CREATE DATABASE IF NOT EXISTS db_uas;
USE db_uas;

CREATE TABLE buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(100) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  tahun INT NOT NULL
);

INSERT INTO buku (judul, penulis, tahun) VALUES
('Pemrograman Web Dasar', 'Budi Santoso', 2021),
('Belajar PHP & MySQL', 'Siti Aminah', 2022);
