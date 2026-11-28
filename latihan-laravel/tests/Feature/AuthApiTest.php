<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_registrasi_berhasil(): void
    {
        $respons = $this->postJson('/api/auth/register', [
            'name' => 'Eko Saputra',
            'email' => 'eko@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $respons->assertStatus(201)
            ->assertJsonStructure([
                'sukses',
                'pesan',
                'data' => [
                    'pengguna' => ['id', 'nama', 'email', 'peran'],
                    'token',
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'eko@example.com',
            'peran' => 'mahasiswa',
        ]);
    }

    public function test_login_berhasil(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'rahasia123',
            'peran' => 'admin',
        ]);

        $respons = $this->postJson('/api/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'rahasia123',
        ]);

        $respons->assertStatus(200)
            ->assertJsonStructure([
                'sukses',
                'pesan',
                'data' => [
                    'pengguna' => ['id', 'nama', 'email', 'peran'],
                    'token',
                ],
            ]);
    }

    public function test_login_gagal_dengan_kata_sandi_salah(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'rahasia123',
        ]);

        $respons = $this->postJson('/api/auth/login', [
            'email' => 'admin@example.com',
            'password' => 'salah123',
        ]);

        $respons->assertStatus(401);
    }

    public function test_profil_memerlukan_token(): void
    {
        $this->getJson('/api/auth/profil')->assertStatus(401);
    }

    public function test_profil_dengan_token(): void
    {
        Sanctum::actingAs(User::factory()->create(['peran' => 'admin']), ['mahasiswa:baca']);

        $respons = $this->getJson('/api/auth/profil');

        $respons->assertStatus(200)
            ->assertJsonStructure([
                'sukses',
                'data' => ['id', 'nama', 'email', 'peran', 'kemampuan'],
            ]);
    }

    public function test_logout_mencabut_token(): void
    {
        $pengguna = User::factory()->create();
        $token = $pengguna->createToken('uji')->plainTextToken;

        $respons = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/auth/logout');

        $respons->assertStatus(200);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }
}
