<?php
namespace Core;

interface ReservableInterface {
    public function hitungTotalBiaya(): float;
    public function validasiJadwal(): bool;
}
