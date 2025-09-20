CREATE DATABASE sekolah;

USE sekolah;

CREATE TABLE students (
    id INT(11) PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL,
    jekel ENUM('L', 'P') NOT NULL,
    tanggal_lahir DATE NOT NULL
);

INSERT INTO students (nama, jekel, tanggal_lahir) VALUES
('Ahmad Rizqi', 'L', '2005-03-15'),
('Siti Rahayu', 'P', '2006-07-22'),
('Budi Santoso', 'L', '2005-11-08');
