<?php

namespace App\Http\Controllers;

use App\Models\PesanMasuk;
use App\Services\ExternalApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __construct(private readonly ExternalApiService $externalApi)
    {
    }

    public function index(): View
    {
        $profil = $this->getProfil();
        $cuaca = $this->externalApi->getJakartaWeather();

        return view('index', [
            'profil' => $profil,
            'cuaca' => $cuaca,
            'list_pendidikan' => $this->getOrderedRows('tbl_pendidikan', (int) $profil['id']),
            'list_pengalaman' => $this->getOrderedRows('tbl_pengalaman', (int) $profil['id']),
        ]);
    }

    public function portfolio(): View
    {
        $profil = $this->getProfil();

        return view('portfolio', [
            'profil' => $profil,
            'list_portofolio' => $this->getOrderedRows('tbl_portofolio', (int) $profil['id']),
            'list_skill' => $this->getOrderedRows('tbl_skill', (int) $profil['id']),
        ]);
    }

    public function contact(): View
    {
        $profil = $this->getProfil();

        return view('contact', [
            'profil' => $profil,
            'list_kontak' => $this->getOrderedRows('tbl_kontak', (int) $profil['id']),
            'provinsi' => $this->externalApi->getProvinces(),
        ]);
    }

    public function kota(string $idProvinsi): JsonResponse
    {
        return response()->json($this->externalApi->getRegencies($idProvinsi));
    }

    public function apiExplorer(): View
    {
        $profil = $this->getProfil();

        return view('api-explorer', [
            'profil' => $profil,
            'cuaca' => $this->externalApi->getJakartaWeather(),
            'list_portofolio' => $this->getOrderedRows('tbl_portofolio', (int) $profil['id']),
            'list_skill' => $this->getOrderedRows('tbl_skill', (int) $profil['id']),
        ]);
    }

    public function storeContact(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:255'],
            'provinsi' => ['nullable', 'string', 'max:120'],
            'kota' => ['nullable', 'string', 'max:120'],
            'pesan' => ['required', 'string', 'max:5000'],
        ]);

        PesanMasuk::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'] ?? null,
            'provinsi' => $validated['provinsi'] ?? null,
            'kota' => $validated['kota'] ?? null,
            'pesan' => $validated['pesan'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesan berhasil dikirim dan disimpan.',
                'nama' => $validated['nama'],
                'provinsi' => $validated['provinsi'] ?? null,
                'kota' => $validated['kota'] ?? null,
            ], 201);
        }

        return back()->with('success', 'Pesan berhasil dikirim dan disimpan.');
    }

    private function getProfil(): array
    {
        $row = DB::table('tbl_data_pribadi')->first();

        if ($row) {
            return (array) $row;
        }

        return [
            'id' => 1,
            'nama' => 'Zacky Adrian',
            'headline' => 'Mahasiswa Teknik Informatika yang berfokus pada Software Development dan AI Engineering.',
            'deskripsi' => 'Terbiasa menangani infrastruktur IT, pemeliharaan server, dan pengembangan situs web.',
            'foto' => 'assets/profile.jpg',
            'github_url' => 'https://github.com/zackyadrian88',
            'linkedin_url' => 'https://www.linkedin.com/in/zacky-adrian-84123a29b/',
            'status_ketersediaan' => 'Tersedia untuk proyek terpilih (Available for selected projects)',
        ];
    }

    private function getOrderedRows(string $table, int $profilId): array
    {
        return DB::table($table)
            ->where('profil_id', $profilId)
            ->orderBy('urutan')
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();
    }
}
