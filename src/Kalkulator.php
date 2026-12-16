<?php

class Kalkulator
{
    // 1. Kuadrat
    public function kuadrat($angka)
    {
        if (!is_numeric($angka)) {
            throw new InvalidArgumentException("Input harus angka");
        }

        return $angka * $angka;
    }

    // 2. Penjumlahan
    public function tambah($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            throw new InvalidArgumentException("Input harus angka");
        }

        return $a + $b;
    }

    // 3. Pengurangan
    public function kurang($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            throw new InvalidArgumentException("Input harus angka");
        }

        return $a - $b;
    }

    // 4. Perkalian
    public function kali($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            throw new InvalidArgumentException("Input harus angka");
        }

        return $a * $b;
    }

    // 5. Modulus
    public function modulus($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            throw new InvalidArgumentException("Input harus angka");
        }

        if ($b == 0) {
            throw new InvalidArgumentException("Modulus tidak boleh nol");
        }

        return $a % $b;
    }
}
