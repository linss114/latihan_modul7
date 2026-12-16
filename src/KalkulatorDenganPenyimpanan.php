
<?php

require_once __DIR__ . '/PenyimpananHasil.php';

class KalkulatorDenganPenyimpanan
{
    private $penyimpanan;

    public function __construct(PenyimpananHasil $penyimpanan)
    {
        $this->penyimpanan = $penyimpanan;
    }

    public function tambahDanSimpan($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            throw new InvalidArgumentException("Input harus angka");
        }

        $hasil = $a + $b;

        if (!$this->penyimpanan->simpan($hasil)) {
            throw new RuntimeException("Gagal menyimpan hasil");
        }

        return $hasil;
    }
}
