
<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/KalkulatorDenganPenyimpanan.php';

class KalkulatorDenganPenyimpananTest extends TestCase
{
    public function testTambahDanSimpanDenganStub()
    {
        // Membuat objek Stub
        $stub = $this->createStub(PenyimpananHasil::class);

        // Menentukan hasil tiruan
        $stub->method('simpan')
             ->willReturn(true);

        // Menggunakan Stub pada kalkulator
        $kalkulator = new KalkulatorDenganPenyimpanan($stub);

        // Menjalankan pengujian
        $hasil = $kalkulator->tambahDanSimpan(10, 5);

        $this->assertEquals(15, $hasil);
    }

    public function testGagalMenyimpanDenganStub()
    {
        $stub = $this->createStub(PenyimpananHasil::class);

        $stub->method('simpan')
             ->willReturn(false);

        $kalkulator = new KalkulatorDenganPenyimpanan($stub);

        $this->expectException(RuntimeException::class);

        $kalkulator->tambahDanSimpan(10, 5);
    }
}
