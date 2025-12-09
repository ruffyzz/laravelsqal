<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class MahasiswaFeatureTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase;

    public function test_create(): void
    {
        $response = $this->post('/mahasiswa',[
            'nim' => '12345678',
            'nama_lengkap' => 'Rafi Aryasuta',
            'jurusan' => 'Genjot',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2000-1-1',
            'no_hp' => '083974326463',
            'email' => 'ruffyarzz@gmail.com',
            'alamat_tinggal' => 'Cimahi',
        ]);

        $response->assertStatus(302);
        $this->assertDatabaseHas('mahasiswa',[
            'nim' => 12345678,
            'nama_lengkap' => 'Rafi Aryasuta'
        ]);
    }
}
