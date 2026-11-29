<?php
namespace Exceptions;

use Exception;

class JadwalBentrokException extends Exception {
    public function __construct(string $lapangan, string $tanggal, string $jam) {
        $message = "Jadwal Bentrok! {$lapangan} pada tanggal {$tanggal} jam {$jam} sudah dipesan tim lain.";
        parent::__construct($message, 409);
    }
}
