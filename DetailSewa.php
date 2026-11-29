<?php
namespace Models;

use Core\BaseModel;

class DetailSewa extends BaseModel {
    private int $jumlah = 1;
    private float $subtotal = 0.0;
    private ?Perlengkapan $perlengkapan = null;

    public function getJumlah(): int {
        return $this->jumlah;
    }

    public function setJumlah(int $jumlah): void {
        $this->jumlah = max(1, $jumlah);
    }

    public function getSubtotal(): float {
        return $this->subtotal;
    }

    public function setPerlengkapan(?Perlengkapan $perlengkapan): void {
        $this->perlengkapan = $perlengkapan;
    }

    public function hitungSubtotal(?float $hargaSatuan = null): float {
        $harga = $hargaSatuan ?? ($this->perlengkapan ? $this->perlengkapan->getHargaSewa() : 0.0);
        $this->subtotal = max(0.0, $harga * max(1, $this->jumlah));
        return $this->subtotal;
    }

    public function getTableName(): string {
        return 'detail_sewa';
    }
}