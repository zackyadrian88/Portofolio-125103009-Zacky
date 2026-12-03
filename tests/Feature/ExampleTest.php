<?php

namespace Tests\Feature;

use Database\Seeders\PortfolioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_pages_return_successful_responses(): void
    {
        $this->seed(PortfolioSeeder::class);

        $this->get('/')->assertStatus(200)->assertSee('Zacky Adrian');
        $this->get('/portfolio')->assertStatus(200)->assertSee('Workshop Database System');
        $this->get('/contact')->assertStatus(200)->assertSee('Informasi Kontak');
    }

    public function test_contact_form_stores_message_in_pesan_masuk_table(): void
    {
        $response = $this->postJson('/contact', [
            'nama' => 'Jin Kazama',
            'email' => 'jin@example.com',
            'pesan' => 'Halo, saya tertarik berdiskusi.',
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('Pesan_masuk', [
            'nama' => 'Jin Kazama',
            'email' => 'jin@example.com',
            'pesan' => 'Halo, saya tertarik berdiskusi.',
        ]);

        $this->postJson('/contact', ['nama' => '', 'pesan' => ''])
            ->assertStatus(422);
    }
}
