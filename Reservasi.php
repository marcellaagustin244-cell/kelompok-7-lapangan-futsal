<?php
namespace Models;

use Core\BaseModel;

class Reservasi extends BaseModel {
    private int $id_reservasi = 0;
    private string $tanggal_main = '';
    private int $durasi = 1;
    private float $total_biaya = 0.0;

    private int $penyewa_id = 0;
    private int $lapangan_id = 0;
    private float $tarif_per_jam = 0.0;
    private string $status = 'pending';

    public function getIdReservasi(): int {
        return $this->id_reservasi;
    }

    public function setIdReservasi(int $id_reservasi): void {
        $this->id_reservasi = $id_reservasi;
    }

    public function getTanggalMain(): string {
        return $this->tanggal_main;
    }

    public function setTanggalMain(string $tanggal_main): void {
        $this->tanggal_main = $tanggal_main;
    }

    public function getDurasi(): int {
        return $this->durasi;
    }

    public function setDurasi(int $durasi): void {
        $this->durasi = max(1, $durasi);
    }

    public function getTotalBiaya(): float {
        return $this->total_biaya;
    }

    public function setTotalBiaya(float $total_biaya): void {
        $this->total_biaya = max(0.0, $total_biaya);
    }

    public function getPenyewaId(): int {
        return $this->penyewa_id;
    }

    public function setPenyewaId(int $penyewa_id): void {
        $this->penyewa_id = $penyewa_id;
    }

    public function getLapanganId(): int {
        return $this->lapangan_id;
    }

    public function setLapanganId(int $lapangan_id): void {
        $this->lapangan_id = $lapangan_id;
    }

    public function getTarifPerJam(): float {
        return $this->tarif_per_jam;
    }

    public function setTarifPerJam(float $tarif_per_jam): void {
        $this->tarif_per_jam = max(0.0, $tarif_per_jam);
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function hitungTotal(?Lapangan $lapangan = null, float $biayaPerlengkapan = 0.0): float {
        $jam = max(1, $this->durasi);

        if ($lapangan !== null) {
            $subtotalLapangan = $lapangan->hitungBiaya($jam);
        } else {
            $subtotalLapangan = $this->tarif_per_jam * $jam;
        }

        $this->total_biaya = max(0.0, $subtotalLapangan + $biayaPerlengkapan);
        return $this->total_biaya;
    }

    public function batalkan(): void {
        $this->status = 'batal';

        if ($this->id_reservasi > 0) {
            $sql = "UPDATE bookings SET status_booking = 'batal' WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->execute([':id' => $this->id_reservasi]);
        }
    }

    public function getTableName(): string {
        return 'bookings';
    }
}