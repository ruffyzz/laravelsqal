<?php

namespace Tests\Unit;

use App\Models\Mahasiswa;
use Tests\TestCase;

class MahasiswaTest extends TestCase
{
    public function test_hitung_usia_mahasiswa(): void
    {
        $mahasiswa = new Mahasiswa([
            'tanggal_lahir' => '2000-01-01',
        ]);

        $this->assertEquals(25, $mahasiswa->hitungUmur());
    }
}
