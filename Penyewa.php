<?php
namespace Models;

class Penyewa extends Akun {
    protected int $id_penyewa = 0;
    protected string $no_hp = '';

    public function getIdPenyewa(): int {
        return $this->id_penyewa;
    }

    public function setIdPenyewa(int $id_penyewa): void {
        $this->id_penyewa = $id_penyewa;
    }

    public function getNoHp(): string {
        return $this->no_hp;
    }

    public function setNoHp(string $no_hp): void {
        $this->no_hp = $no_hp;
    }

    public function buatReservasi(
        string $tanggalMain = '',
        int $durasi = 1,
        float $tarifPerJam = 0.0,
        int $lapanganId = 0
    ): Reservasi {
        $reservasi = new Reservasi();
        $reservasi->setTanggalMain($tanggalMain !== '' ? $tanggalMain : date('Y-m-d'));
        $reservasi->setDurasi($durasi > 0 ? $durasi : 1);
        $reservasi->setTarifPerJam($tarifPerJam);
        $reservasi->setLapanganId($lapanganId);
        $reservasi->setPenyewaId($this->id_penyewa > 0 ? $this->id_penyewa : ($this->id_akun ?? 0));
        $reservasi->hitungTotal();

        return $reservasi;
    }
}