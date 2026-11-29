<?php

namespace Tests\Feature;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MahasiswaApiTest extends TestCase
{
    use RefreshDatabase;

    private function buatProgramStudi(): ProgramStudi
    {
        return ProgramStudi::create([
            'kode' => 'TK',
            'nama' => 'Teknik Komputer',
            'jenjang' => 'S1',
        ]);
    }

    private function buatMahasiswa(ProgramStudi $programStudi, array $tambahan = []): Mahasiswa
    {
        return Mahasiswa::create(array_merge([
            'program_studi_id' => $programStudi->id,
            'nim' => 'H1A125001',
            'nama' => 'Eko Saputra',
            'email' => 'eko@example.com',
            'angkatan' => 2025,
            'ipk' => 3.55,
            'aktif' => true,
        ], $tambahan));
    }

    public function test_daftar_mahasiswa_menolak_permintaan_tanpa_token(): void
    {
        $this->getJson('/api/mahasiswa')->assertStatus(401);
    }

    public function test_daftar_mahasiswa_tanpa_header_json_tetap_401(): void
    {
        $this->get('/api/mahasiswa')
            ->assertStatus(401)
            ->assertJsonPath('sukses', false);
    }

    public function test_daftar_mahasiswa_mengembalikan_struktur_yang_benar(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $programStudi = $this->buatProgramStudi();
        $this->buatMahasiswa($programStudi);

        $respons = $this->getJson('/api/mahasiswa');

        $respons->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'nim', 'nama', 'angkatan', 'ipk'],
                ],
                'meta' => ['current_page', 'last_page', 'total'],
            ])
            ->assertJsonPath('data.0.nim', 'H1A125001');
    }

    public function test_membuat_mahasiswa_dengan_data_valid(): void
    {
        Sanctum::actingAs(
            User::factory()->create(['peran' => 'admin']),
            ['mahasiswa:tulis']
        );

        $programStudi = $this->buatProgramStudi();

        $respons = $this->postJson('/api/mahasiswa', [
            'program_studi_id' => $programStudi->id,
            'nim' => 'H1A125010',
            'nama' => 'Gita Permata',
            'email' => 'gita@example.com',
            'angkatan' => 2025,
            'ipk' => 3.70,
        ]);

        $respons->assertStatus(201);

        $this->assertDatabaseHas('mahasiswas', ['nim' => 'H1A125010']);
    }

    public function test_membuat_mahasiswa_dengan_data_tidak_valid(): void
    {
        Sanctum::actingAs(
            User::factory()->create(['peran' => 'admin']),
            ['mahasiswa:tulis']
        );

        $respons = $this->postJson('/api/mahasiswa', [
            'nama' => 'Ab',
        ]);

        $respons->assertStatus(422);
    }

    public function test_membuat_mahasiswa_ditolak_tanpa_kemampuan_tulis(): void
    {
        Sanctum::actingAs(
            User::factory()->create(),
            ['mahasiswa:baca']
        );

        $programStudi = $this->buatProgramStudi();

        $respons = $this->postJson('/api/mahasiswa', [
            'program_studi_id' => $programStudi->id,
            'nim' => 'H1A125011',
            'nama' => 'Gita Permata',
            'email' => 'gita2@example.com',
            'angkatan' => 2025,
        ]);

        $respons->assertStatus(403);
    }

    public function test_menampilkan_mahasiswa_yang_tidak_ada(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/mahasiswa/999999')->assertStatus(404);
    }

    public function test_menghapus_mahasiswa_sebagai_admin(): void
    {
        Sanctum::actingAs(
            User::factory()->create(['peran' => 'admin']),
            ['mahasiswa:tulis']
        );

        $programStudi = $this->buatProgramStudi();
        $mahasiswa = $this->buatMahasiswa($programStudi);

        $this->deleteJson('/api/mahasiswa/'.$mahasiswa->id)->assertStatus(200);

        $this->assertDatabaseMissing('mahasiswas', ['id' => $mahasiswa->id]);
    }

    public function test_menghapus_mahasiswa_ditolak_untuk_non_admin(): void
    {
        Sanctum::actingAs(
            User::factory()->create(['peran' => 'mahasiswa']),
            ['mahasiswa:tulis']
        );

        $programStudi = $this->buatProgramStudi();
        $mahasiswa = $this->buatMahasiswa($programStudi);

        $this->deleteJson('/api/mahasiswa/'.$mahasiswa->id)->assertStatus(403);
    }
}
