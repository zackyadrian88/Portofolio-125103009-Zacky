CREATE DATABASE IF NOT EXISTS `db_portofolio`
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE `db_portofolio`;

DROP TABLE IF EXISTS `tbl_kontak`;
DROP TABLE IF EXISTS `tbl_skill`;
DROP TABLE IF EXISTS `tbl_portofolio`;
DROP TABLE IF EXISTS `tbl_pengalaman`;
DROP TABLE IF EXISTS `tbl_pendidikan`;
DROP TABLE IF EXISTS `tbl_data_pribadi`;

CREATE TABLE `tbl_data_pribadi` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nama` VARCHAR(100) NOT NULL,
  `headline` TEXT NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `foto` VARCHAR(255) NOT NULL,
  `github_url` VARCHAR(255) NOT NULL,
  `linkedin_url` VARCHAR(255) NOT NULL,
  `status_ketersediaan` VARCHAR(150) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_pendidikan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `profil_id` INT NOT NULL,
  `jenjang` VARCHAR(100) NOT NULL,
  `institusi` VARCHAR(150) NOT NULL,
  `periode` VARCHAR(100) NOT NULL,
  `status` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `urutan` INT NOT NULL DEFAULT 1,
  CONSTRAINT `fk_pendidikan_profil`
    FOREIGN KEY (`profil_id`) REFERENCES `tbl_data_pribadi` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_pengalaman` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `profil_id` INT NOT NULL,
  `jabatan` VARCHAR(150) NOT NULL,
  `institusi` VARCHAR(150) NOT NULL,
  `tahun` VARCHAR(50) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `urutan` INT NOT NULL DEFAULT 1,
  CONSTRAINT `fk_pengalaman_profil`
    FOREIGN KEY (`profil_id`) REFERENCES `tbl_data_pribadi` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_portofolio` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `profil_id` INT NOT NULL,
  `judul` VARCHAR(150) NOT NULL,
  `tahun` VARCHAR(20) NOT NULL,
  `kategori` VARCHAR(100) NOT NULL,
  `deskripsi` TEXT NOT NULL,
  `link_demo` VARCHAR(255) DEFAULT NULL,
  `link_github` VARCHAR(255) DEFAULT NULL,
  `link_detail` VARCHAR(255) DEFAULT NULL,
  `urutan` INT NOT NULL DEFAULT 1,
  CONSTRAINT `fk_portofolio_profil`
    FOREIGN KEY (`profil_id`) REFERENCES `tbl_data_pribadi` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_skill` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `profil_id` INT NOT NULL,
  `kategori` VARCHAR(100) NOT NULL,
  `nama_skill` TEXT NOT NULL,
  `urutan` INT NOT NULL DEFAULT 1,
  CONSTRAINT `fk_skill_profil`
    FOREIGN KEY (`profil_id`) REFERENCES `tbl_data_pribadi` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tbl_kontak` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `profil_id` INT NOT NULL,
  `jenis_kontak` VARCHAR(50) NOT NULL,
  `label` VARCHAR(100) NOT NULL,
  `nilai` VARCHAR(255) NOT NULL,
  `url` VARCHAR(255) DEFAULT NULL,
  `urutan` INT NOT NULL DEFAULT 1,
  CONSTRAINT `fk_kontak_profil`
    FOREIGN KEY (`profil_id`) REFERENCES `tbl_data_pribadi` (`id`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tbl_data_pribadi` (`id`, `nama`, `headline`, `deskripsi`, `foto`, `github_url`, `linkedin_url`, `status_ketersediaan`) VALUES
(1,
 'Zacky Adrian',
 'Mahasiswa Teknik Informatika yang berfokus pada Software Development dan AI Engineering.',
 'Terbiasa menangani infrastruktur IT, pemeliharaan server, dan pengembangan situs web. Aktif mengembangkan solusi menggunakan React.js, Laravel, Python, C++, dan TypeScript.',
 'assets/profile.jpg',
 'https://github.com/zackyadrian88',
 'https://www.linkedin.com/in/zacky-adrian-84123a29b/',
 'Tersedia untuk proyek terpilih (Available for selected projects)'
);

INSERT INTO `tbl_pendidikan` (`profil_id`, `jenjang`, `institusi`, `periode`, `status`, `deskripsi`, `urutan`) VALUES
(1, 'S1 Teknik Informatika', 'Universitas Paramadina', '2023 - Sekarang', 'Mahasiswa Aktif', 'Mahasiswa aktif. Fokus pada Software Development dan AI Engineering.', 1),
(1, 'Teknik Komputer dan Jaringan', 'SMK HUTAMA', '2023', 'Alumni / Lulus', 'Sekolah Menengah Kejuruan SMK HUTAMA.', 2);

INSERT INTO `tbl_pengalaman` (`profil_id`, `jabatan`, `institusi`, `tahun`, `deskripsi`, `urutan`) VALUES
(1,
 'IT Support Intern',
 'Pusdatin Kemhan RI',
 '2023',
 'Memelihara keandalan infrastruktur IT dan sistem informasi institusi.
Memberikan dukungan teknis harian (technical support) serta penyelesaian masalah.
Pemeliharaan rutin server dan database.
Penyempurnaan situs web untuk mendukung kebutuhan operasional khusus.',
 1
);

INSERT INTO `tbl_portofolio` (`profil_id`, `judul`, `tahun`, `kategori`, `deskripsi`, `link_demo`, `link_github`, `link_detail`, `urutan`) VALUES
(1,
 'Workshop Database System',
 '2025',
 'Database Management',
 'Sistem manajemen database untuk operasional bengkel/workshop.',
 NULL,
 'https://github.com/zackyadrian88/Database-Bengkel',
 'https://github.com/zackyadrian88/Database-Bengkel',
 1
),
(1,
 'Photomatics Photobooth',
 '2026',
 'Application Development',
 'Aplikasi photobooth interaktif. Live demo tersedia di ctrlsnap.rypl.my.id.',
 'https://ctrlsnap.rypl.my.id',
 'https://github.com/zackyadrian88/Photomatics-Photobooth',
 'https://ctrlsnap.rypl.my.id',
 2
),
(1,
 'Website Portofolio Pribadi',
 '2026',
 'Web Development',
 'Website portofolio satu halaman (landing page) bergaya Refined Brutalism, perpaduan minimalisme ala Apple dan Neo-Brutalism, dibangun dengan React.js dan Tailwind CSS serta animasi saat scroll. Live demo tersedia di portofolio-zackyadrian.vercel.app.',
 'https://portofolio-zackyadrian.vercel.app/',
 'https://github.com/zackyadrian88',
 'https://portofolio-zackyadrian.vercel.app/',
 3
);

INSERT INTO `tbl_skill` (`profil_id`, `kategori`, `nama_skill`, `urutan`) VALUES
(1, 'Bahasa Pemrograman', 'JavaScript, TypeScript, Python, C++', 1),
(1, 'Framework & Library', 'React.js, Laravel, Bootstrap', 2),
(1, 'Database & Tools', 'MongoDB, VSCode, Figma, Git & GitHub', 3);

INSERT INTO `tbl_kontak` (`profil_id`, `jenis_kontak`, `label`, `nilai`, `url`, `urutan`) VALUES
(1, 'github', 'GitHub', 'zackyadrian88', 'https://github.com/zackyadrian88', 1),
(1, 'linkedin', 'LinkedIn', 'Zacky Adrian', 'https://www.linkedin.com/in/zacky-adrian-84123a29b/', 2),
(1, 'status', 'Status', 'Tersedia untuk proyek terpilih (Available for selected projects)', NULL, 3);

