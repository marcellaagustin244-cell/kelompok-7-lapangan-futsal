<?php
namespace Models;

use Core\BaseModel;

class Perlengkapan extends BaseModel {
    private int $id_perlengkapan = 0;
    private string $nama = '';
    private float $harga_sewa = 0.0;
    private int $stok = 0;

    public function getIdPerlengkapan(): int {
        return $this->id_perlengkapan;
    }

    public function setIdPerlengkapan(int $id_perlengkapan): void {
        $this->id_perlengkapan = $id_perlengkapan;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function setNama(string $nama): void {
        $this->nama = $nama;
    }

    public function getHargaSewa(): float {
        return $this->harga_sewa;
    }

    public function setHargaSewa(float $harga_sewa): void {
        $this->harga_sewa = max(0.0, $harga_sewa);
    }

    public function getStok(): int {
        return $this->stok;
    }

    public function setStok(int $stok): void {
        $this->stok = max(0, $stok);
    }

    public function tambah(int $qty = 1): void {
        $this->stok += max(1, $qty);
    }

    public function hapus(int $qty = 1): void {
        $this->stok = max(0, $this->stok - max(1, $qty));
    }

    public function getTableName(): string {
        return 'perlengkapan';
    }
}