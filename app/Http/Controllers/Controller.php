<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

abstract class Controller
{
    /**
     * Resolve the active profile ID, seeding a default record if the table is empty.
     */
    protected function resolveProfilId(): int
    {
        $id = DB::table('tbl_data_pribadi')->value('id');

        if ($id) {
            return (int) $id;
        }

        return (int) DB::table('tbl_data_pribadi')->insertGetId([
            'nama' => 'Zacky Adrian',
            'headline' => 'Mahasiswa Teknik Informatika yang berfokus pada Software Development dan AI Engineering.',
            'deskripsi' => 'Terbiasa menangani infrastruktur IT, pemeliharaan server, dan pengembangan situs web.',
            'foto' => 'assets/profile.jpg',
            'github_url' => 'https://github.com/zackyadrian88',
            'linkedin_url' => 'https://www.linkedin.com/in/zacky-adrian-84123a29b/',
            'status_ketersediaan' => 'Tersedia untuk proyek terpilih (Available for selected projects)',
        ]);
    }
}
