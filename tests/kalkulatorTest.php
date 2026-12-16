<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Kalkulator.php';

class KalkulatorTest extends TestCase
{
    private $kalkulator;

    protected function setUp(): void
    {
        $this->kalkulator = new Kalkulator();
    }

    // 1. KUADRAT

    public function testKuadratPositive()
    {
        $this->assertEquals(25, $this->kalkulator->kuadrat(5));
    }

    public function testKuadratNegative()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->kalkulator->kuadrat("abc");
    }

    public function testKuadratEdgeNol()
    {
        $this->assertEquals(0, $this->kalkulator->kuadrat(0));
    }

    // 2. PENJUMLAHAN

    public function testTambahPositive()
    {
        $this->assertEquals(15, $this->kalkulator->tambah(10, 5));
    }

    public function testTambahNegative()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->kalkulator->tambah("abc", 5);
    }

    public function testTambahEdgeNol()
    {
        $this->assertEquals(0, $this->kalkulator->tambah(0, 0));
    }

    // 3. PENGURANGAN

    public function testKurangPositive()
    {
        $this->assertEquals(5, $this->kalkulator->kurang(10, 5));
    }

    public function testKurangNegative()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->kalkulator->kurang(10, "abc");
    }

    public function testKurangEdgeNol()
    {
        $this->assertEquals(0, $this->kalkulator->kurang(5, 5));
    }

    // 4. PERKALIAN

    public function testKaliPositive()
    {
        $this->assertEquals(50, $this->kalkulator->kali(10, 5));
    }

    public function testKaliNegative()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->kalkulator->kali("abc", 5);
    }

    public function testKaliEdgeNol()
    {
        $this->assertEquals(0, $this->kalkulator->kali(10, 0));
    }

    // 5. MODULUS

    public function testModulusPositive()
    {
        $this->assertEquals(1, $this->kalkulator->modulus(10, 3));
    }

    public function testModulusNegative()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->kalkulator->modulus("abc", 3);
    }

    public function testModulusEdgeNol()
    {
        $this->assertEquals(0, $this->kalkulator->modulus(10, 5));
    }

    public function testModulusPembagiNol()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->kalkulator->modulus(10, 0);
    }
}