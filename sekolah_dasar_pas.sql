-- Database: `sekolah_dasar_pas`
CREATE DATABASE IF NOT EXISTS `sekolah_dasar_pas` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sekolah_dasar_pas`;

-- --------------------------------------------------------
-- Struktur tabel `admin`
-- --------------------------------------------------------
CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Akun admin default untuk pengujian
INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', 'admin123');

-- --------------------------------------------------------
-- Struktur tabel `pendaftaran`
-- --------------------------------------------------------
CREATE TABLE `pendaftaran` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `jenis_kelamin` varchar(20) NOT NULL,
  `tempat_lahir` varchar(100) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `nik` varchar(20) DEFAULT NULL,
  `asal_tk` varchar(100) DEFAULT NULL,
  `alamat_lengkap` text NOT NULL,
  `nama_ayah` varchar(100) NOT NULL,
  `nama_ibu` varchar(100) NOT NULL,
  `pekerjaan_ortu` varchar(100) NOT NULL,
  `no_hp_ortu` varchar(20) NOT NULL,
  `akta_kelahiran` varchar(255) DEFAULT NULL,
  `kk` varchar(255) DEFAULT NULL,
  `pas_foto` varchar(255) DEFAULT NULL,
  `tanggal_daftar` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Contoh data pendaftar (terhubung dengan sampel file di folder uploads/)
INSERT INTO `pendaftaran` (`id`, `nama_lengkap`, `jenis_kelamin`, `tempat_lahir`, `tanggal_lahir`, `nik`, `asal_tk`, `alamat_lengkap`, `nama_ayah`, `nama_ibu`, `pekerjaan_ortu`, `no_hp_ortu`, `akta_kelahiran`, `kk`, `pas_foto`) VALUES
(1, 'Ahmad Fauzan Pratama', 'Laki-laki', 'Purbalingga', '2019-05-14', '3303011405190001', 'TK Pertiwi Purbalingga', 'Jl. Jend. Sudirman No. 45, Purbalingga', 'Budi Santoso', 'Siti Aminah', 'Karyawan Swasta', '081234567890', '1760170637_Screenshot (1).png', '1760170637_Screenshot (2).png', '1760170637_Screenshot (3).png');