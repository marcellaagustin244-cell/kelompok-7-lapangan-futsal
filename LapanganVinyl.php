<?php
namespace Models;
use Models\Lapangan;

class LapanganVinyl extends Lapangan {
    private float $diskon = 0.0;

    public function getDiskon(): float {
        return $this->diskon;
    }

    public function setDiskon(float $diskon): void {
        $this->diskon = max(0.0, $diskon);
    }

    public function hitungBiaya(int $durasi): float {
        $jam = max(1, $durasi);
        $total = $this->harga_per_jam * $jam;
        $potongan = $total * ($this->diskon / 100);
        return max(0.0, $total - $potongan);
    }

    public function getJenis(): string {
        return 'vinyl';
    } 
   
}