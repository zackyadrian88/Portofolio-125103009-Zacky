<?php

namespace Tests\Feature;

use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ApiPracticeTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_displays_weather_banner(): void
    {
        $this->seed(PortfolioSeeder::class);

        Http::fake([
            'api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 30.5,
                    'wind_speed_10m' => 11.2,
                ],
                'current_units' => [
                    'temperature_2m' => '°C',
                    'wind_speed_10m' => 'km/h',
                ],
            ], 200),
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Cuaca Jakarta saat ini:')
            ->assertSee('30.5 °C');
    }

    public function test_home_handles_weather_api_offline_fallback(): void
    {
        $this->seed(PortfolioSeeder::class);

        Http::fake([
            'api.open-meteo.com/*' => Http::response([], 500),
        ]);

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('mode cadangan offline');
    }

    public function test_contact_loads_provinces_and_regencies_and_saves_wilayah(): void
    {
        $this->seed(PortfolioSeeder::class);

        Http::fake([
            'emsifa.github.io/api-wilayah-indonesia/api/provinces.json' => Http::response([
                ['id' => '31', 'name' => 'DKI JAKARTA'],
                ['id' => '32', 'name' => 'JAWA BARAT'],
            ], 200),
            'emsifa.github.io/api-wilayah-indonesia/api/regencies/31.json' => Http::response([
                ['id' => '3171', 'province_id' => '31', 'name' => 'KOTA JAKARTA SELATAN'],
            ], 200),
        ]);

        $this->get('/contact')
            ->assertStatus(200)
            ->assertSee('DKI JAKARTA');

        $this->getJson('/contact/kota/31')
            ->assertStatus(200)
            ->assertJsonFragment(['name' => 'KOTA JAKARTA SELATAN']);

        $this->getJson('/contact/kota/invalid-id')
            ->assertStatus(200)
            ->assertExactJson([]);

        $this->postJson('/contact', [
            'nama' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'provinsi' => 'DKI JAKARTA',
            'kota' => 'KOTA JAKARTA SELATAN',
            'pesan' => 'Uji integrasi API wilayah.',
        ])->assertStatus(201);

        $this->assertDatabaseHas('Pesan_masuk', [
            'nama' => 'Budi Santoso',
            'provinsi' => 'DKI JAKARTA',
            'kota' => 'KOTA JAKARTA SELATAN',
        ]);
    }

    public function test_portofolio_rest_api_crud_validation_and_search(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->getJson('/api/portofolio')
            ->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'judul', 'tahun', 'kategori', 'deskripsi']]]);

        $this->getJson('/api/portofolio?search=Photomatics')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['judul' => 'Photomatics Photobooth']);

        $this->getJson('/api/portofolio?search=TidakAdaSamaSekali')
            ->assertStatus(200)
            ->assertExactJson(['data' => []]);

        $this->getJson('/api/portofolio/1')
            ->assertStatus(200)
            ->assertJsonPath('data.id', 1);

        $this->getJson('/api/portofolio/9999')
            ->assertStatus(404);

        $this->postJson('/api/portofolio', [
            'judul' => '',
            'tahun' => '',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['judul', 'tahun', 'kategori', 'deskripsi']);

        $createResponse = $this->postJson('/api/portofolio', [
            'judul' => 'Sistem Monitoring API',
            'tahun' => '2026',
            'kategori' => 'Backend Engineering',
            'deskripsi' => 'REST API Laravel dengan validasi dan resource JSON.',
        ])->assertStatus(201);

        $createdId = $createResponse->json('data.id');

        $this->putJson("/api/portofolio/{$createdId}", [
            'kategori' => 'Database & API Engineering',
        ])->assertStatus(200)
            ->assertJsonPath('data.kategori', 'Database & API Engineering');

        $this->deleteJson("/api/portofolio/{$createdId}")
            ->assertStatus(204);

        $this->assertDatabaseMissing('tbl_portofolio', ['id' => $createdId]);
    }

    public function test_skills_rest_api_crud_and_api_explorer_page(): void
    {
        $this->seed(PortfolioSeeder::class);

        Http::fake([
            'api.open-meteo.com/*' => Http::response([], 500),
        ]);

        $this->get('/api-explorer')
            ->assertStatus(200)
            ->assertSee('API Explorer')
            ->assertSee('/api/portofolio');

        $this->getJson('/api/skills?search=Laravel')
            ->assertStatus(200)
            ->assertJsonCount(1, 'data');

        $createSkill = $this->postJson('/api/skills', [
            'kategori' => 'API & Testing',
            'nama_skill' => 'REST API, Laravel Sanctum, Postman',
        ])->assertStatus(201);

        $skillId = $createSkill->json('data.id');

        $this->putJson("/api/skills/{$skillId}", [
            'nama_skill' => 'REST API, Sanctum, Postman, PHPUnit',
        ])->assertStatus(200);

        $this->deleteJson("/api/skills/{$skillId}")
            ->assertStatus(204);
    }
}
