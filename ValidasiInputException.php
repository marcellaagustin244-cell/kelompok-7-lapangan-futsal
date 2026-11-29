<?php
namespace Exceptions;

use Exception;

class ValidasiInputException extends Exception {
    public function __construct(string $pesanError) {
        parent::__construct("Validasi Gagal: " . $pesanError, 400);
    }
}
