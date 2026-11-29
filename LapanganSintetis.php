<?php
namespace Models;
use Models\Lapangan;

class LapanganSintetis extends Lapangan {
    private float $biaya_perawatan = 0.0;

    public function getBiayaPerawatan(): float {
        return $this->biaya_perawatan;
    }

    public function setBiayaPerawatan(float $biaya_perawatan): void {
        $this->biaya_perawatan = max(0.0, $biaya_perawatan);
    }

    public function hitungBiaya(int $durasi): float {
        $jam = max(1, $durasi);
        return ($this->harga_per_jam * $jam) + $this->biaya_perawatan;
    }

    public function getJenis(): string {
        return 'sintetis';
    }
}