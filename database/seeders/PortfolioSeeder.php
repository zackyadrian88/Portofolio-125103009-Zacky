<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        if (DB::table('tbl_data_pribadi')->exists()) {
            return;
        }

        DB::table('tbl_data_pribadi')->insert([
            'id' => 1,
            'nama' => 'Zacky Adrian',
            'headline' => 'Mahasiswa Teknik Informatika yang berfokus pada Software Development dan AI Engineering.',
            'deskripsi' => 'Terbiasa menangani infrastruktur IT, pemeliharaan server, dan pengembangan situs web. Aktif mengembangkan solusi menggunakan React.js, Laravel, Python, C++, dan TypeScript.',
            'foto' => 'assets/profile.jpg',
            'github_url' => 'https://github.com/zackyadrian88',
            'linkedin_url' => 'https://www.linkedin.com/in/zacky-adrian-84123a29b/',
            'status_ketersediaan' => 'Tersedia untuk proyek terpilih (Available for selected projects)',
        ]);

        DB::table('tbl_pendidikan')->insert([
            [
                'profil_id' => 1,
                'jenjang' => 'S1 Teknik Informatika',
                'institusi' => 'Universitas Paramadina',
                'periode' => '2023 - Sekarang',
                'status' => 'Mahasiswa Aktif',
                'deskripsi' => 'Mahasiswa aktif. Fokus pada Software Development dan AI Engineering.',
                'urutan' => 1,
            ],
            [
                'profil_id' => 1,
                'jenjang' => 'Teknik Komputer dan Jaringan',
                'institusi' => 'SMK HUTAMA',
                'periode' => '2023',
                'status' => 'Alumni / Lulus',
                'deskripsi' => 'Sekolah Menengah Kejuruan SMK HUTAMA.',
                'urutan' => 2,
            ],
        ]);

        DB::table('tbl_pengalaman')->insert([
            [
                'profil_id' => 1,
                'jabatan' => 'IT Support Intern',
                'institusi' => 'Pusdatin Kemhan RI',
                'tahun' => '2023',
                'deskripsi' => "Memelihara keandalan infrastruktur IT dan sistem informasi institusi.\nMemberikan dukungan teknis harian (technical support) serta penyelesaian masalah.\nPemeliharaan rutin server dan database.\nPenyempurnaan situs web untuk mendukung kebutuhan operasional khusus.",
                'urutan' => 1,
            ],
        ]);

        DB::table('tbl_portofolio')->insert([
            [
                'profil_id' => 1,
                'judul' => 'Workshop Database System',
                'tahun' => '2025',
                'kategori' => 'Database Management',
                'deskripsi' => 'Sistem manajemen database untuk operasional bengkel/workshop.',
                'link_demo' => null,
                'link_github' => 'https://github.com/zackyadrian88/Database-Bengkel',
                'link_detail' => 'https://github.com/zackyadrian88/Database-Bengkel',
                'urutan' => 1,
            ],
            [
                'profil_id' => 1,
                'judul' => 'Photomatics Photobooth',
                'tahun' => '2026',
                'kategori' => 'Application Development',
                'deskripsi' => 'Aplikasi photobooth interaktif. Live demo tersedia di ctrlsnap.rypl.my.id.',
                'link_demo' => 'https://ctrlsnap.rypl.my.id',
                'link_github' => 'https://github.com/zackyadrian88/Photomatics-Photobooth',
                'link_detail' => 'https://ctrlsnap.rypl.my.id',
                'urutan' => 2,
            ],
            [
                'profil_id' => 1,
                'judul' => 'Website Portofolio Pribadi',
                'tahun' => '2026',
                'kategori' => 'Web Development',
                'deskripsi' => 'Website portofolio satu halaman (landing page) bergaya Refined Brutalism, perpaduan minimalisme ala Apple dan Neo-Brutalism, dibangun dengan React.js dan Tailwind CSS serta animasi saat scroll. Live demo tersedia di portofolio-zackyadrian.vercel.app.',
                'link_demo' => 'https://portofolio-zackyadrian.vercel.app/',
                'link_github' => 'https://github.com/zackyadrian88',
                'link_detail' => 'https://portofolio-zackyadrian.vercel.app/',
                'urutan' => 3,
            ],
        ]);

        DB::table('tbl_skill')->insert([
            [
                'profil_id' => 1,
                'kategori' => 'Bahasa Pemrograman',
                'nama_skill' => 'JavaScript, TypeScript, Python, C++',
                'urutan' => 1,
            ],
            [
                'profil_id' => 1,
                'kategori' => 'Framework & Library',
                'nama_skill' => 'React.js, Laravel, Bootstrap',
                'urutan' => 2,
            ],
            [
                'profil_id' => 1,
                'kategori' => 'Database & Tools',
                'nama_skill' => 'MongoDB, VSCode, Figma, Git & GitHub',
                'urutan' => 3,
            ],
        ]);

        DB::table('tbl_kontak')->insert([
            [
                'profil_id' => 1,
                'jenis_kontak' => 'github',
                'label' => 'GitHub',
                'nilai' => 'zackyadrian88',
                'url' => 'https://github.com/zackyadrian88',
                'urutan' => 1,
            ],
            [
                'profil_id' => 1,
                'jenis_kontak' => 'linkedin',
                'label' => 'LinkedIn',
                'nilai' => 'Zacky Adrian',
                'url' => 'https://www.linkedin.com/in/zacky-adrian-84123a29b/',
                'urutan' => 2,
            ],
            [
                'profil_id' => 1,
                'jenis_kontak' => 'status',
                'label' => 'Status',
                'nilai' => 'Tersedia untuk proyek terpilih (Available for selected projects)',
                'url' => null,
                'urutan' => 3,
            ],
        ]);
    }
}
