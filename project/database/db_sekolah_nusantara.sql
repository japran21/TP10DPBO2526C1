CREATE DATABASE IF NOT EXISTS `db_sekolah_nusantara`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_sekolah_nusantara`;

-- Hapus tabel dalam urutan dependensi Foreign Key agar aman saat re-import
DROP TABLE IF EXISTS `nilai`;
DROP TABLE IF EXISTS `siswa`;
DROP TABLE IF EXISTS `kelas`;
DROP TABLE IF EXISTS `guru`;

-- 1. Tabel Guru
CREATE TABLE `guru` (
  `id_guru` INT NOT NULL AUTO_INCREMENT,
  `nip` VARCHAR(30) NOT NULL,
  `nama_guru` VARCHAR(100) NOT NULL,
  `bidang_studi` VARCHAR(100) NOT NULL,
  `no_hp` VARCHAR(20) NOT NULL,
  PRIMARY KEY (`id_guru`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel Kelas (Berelasi ke guru sebagai wali kelas via id_guru)
CREATE TABLE `kelas` (
  `id_kelas` INT NOT NULL AUTO_INCREMENT,
  `nama_kelas` VARCHAR(50) NOT NULL,
  `tingkat` ENUM('X', 'XI', 'XII') NOT NULL,
  `ruangan` VARCHAR(50) NOT NULL,
  `id_guru` INT NOT NULL,
  PRIMARY KEY (`id_kelas`),
  KEY `idx_kelas_guru` (`id_guru`),
  CONSTRAINT `fk_kelas_guru`
    FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel Siswa (Berelasi ke kelas via id_kelas)
CREATE TABLE `siswa` (
  `id_siswa` INT NOT NULL AUTO_INCREMENT,
  `nis` VARCHAR(20) NOT NULL,
  `nama_siswa` VARCHAR(100) NOT NULL,
  `jenis_kelamin` ENUM('L', 'P') NOT NULL,
  `tanggal_lahir` DATE NOT NULL,
  `alamat` VARCHAR(255) NOT NULL,
  `id_kelas` INT NOT NULL,
  PRIMARY KEY (`id_siswa`),
  KEY `idx_siswa_kelas` (`id_kelas`),
  CONSTRAINT `fk_siswa_kelas`
    FOREIGN KEY (`id_kelas`) REFERENCES `kelas` (`id_kelas`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel Nilai (Berelasi ke siswa via id_siswa dan guru via id_guru)
CREATE TABLE `nilai` (
  `id_nilai` INT NOT NULL AUTO_INCREMENT,
  `id_siswa` INT NOT NULL,
  `id_guru` INT NOT NULL,
  `mata_pelajaran` VARCHAR(100) NOT NULL,
  `semester` ENUM('Ganjil', 'Genap') NOT NULL,
  `nilai_angka` INT NOT NULL DEFAULT 0,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id_nilai`),
  KEY `idx_nilai_siswa` (`id_siswa`),
  KEY `idx_nilai_guru` (`id_guru`),
  CONSTRAINT `fk_nilai_siswa`
    FOREIGN KEY (`id_siswa`) REFERENCES `siswa` (`id_siswa`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,
  CONSTRAINT `fk_nilai_guru`
    FOREIGN KEY (`id_guru`) REFERENCES `guru` (`id_guru`)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Data Awal (Seed Data)
INSERT INTO `guru` (`id_guru`, `nip`, `nama_guru`, `bidang_studi`, `no_hp`) VALUES
(1, '198203142009011001', 'Drs. Hendra Wijaya, M.Pd.', 'Matematika', '081223344501'),
(2, '198709212011022002', 'Sari Rahmawati, S.Pd.', 'Bahasa Indonesia', '081223344502'),
(3, '199005112014031003', 'Bambang Kusuma, S.Si.', 'Fisika', '081223344503'),
(4, '199211082016042004', 'Dina Permatasari, S.Pd.', 'Bahasa Inggris', '081223344504');

INSERT INTO `kelas` (`id_kelas`, `nama_kelas`, `tingkat`, `ruangan`, `id_guru`) VALUES
(1, 'X IPA 1', 'X', 'Gedung A - Ruang 101', 1),
(2, 'X IPS 1', 'X', 'Gedung A - Ruang 102', 2),
(3, 'XI IPA 1', 'XI', 'Gedung B - Ruang 201', 3),
(4, 'XII IPA 1', 'XII', 'Gedung C - Ruang 301', 4);

INSERT INTO `siswa` (`id_siswa`, `nis`, `nama_siswa`, `jenis_kelamin`, `tanggal_lahir`, `alamat`, `id_kelas`) VALUES
(1, '20261001', 'Aldi Pratama', 'L', '2010-03-15', 'Jl. Pendidikan No. 12, Bandung', 1),
(2, '20261002', 'Nabila Putri', 'P', '2010-07-22', 'Jl. Cihampelas No. 45, Bandung', 1),
(3, '20261003', 'Rizky Ramadhan', 'L', '2010-01-09', 'Jl. Dipatiukur No. 88, Bandung', 2),
(4, '20252001', 'Aulia Azzahra', 'P', '2009-05-18', 'Jl. Setiabudhi No. 31, Bandung', 3),
(5, '20243001', 'Dimas Nugroho', 'L', '2008-11-27', 'Jl. Dago No. 104, Bandung', 4);

INSERT INTO `nilai` (`id_nilai`, `id_siswa`, `id_guru`, `mata_pelajaran`, `semester`, `nilai_angka`, `keterangan`) VALUES
(1, 1, 1, 'Matematika', 'Ganjil', 88, 'Tuntas - Sangat baik pada materi aljabar'),
(2, 2, 2, 'Bahasa Indonesia', 'Ganjil', 92, 'Tuntas - Aktif dalam penulisan karya ilmiah'),
(3, 3, 2, 'Bahasa Indonesia', 'Ganjil', 81, 'Tuntas - Perlu latihan penyuntingan teks'),
(4, 4, 3, 'Fisika', 'Ganjil', 86, 'Tuntas - Memahami konsep hukum Newton dengan baik'),
(5, 5, 4, 'Bahasa Inggris', 'Ganjil', 90, 'Tuntas - Kemampuan speaking sangat baik');
