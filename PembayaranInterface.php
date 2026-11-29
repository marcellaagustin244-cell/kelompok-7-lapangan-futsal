<?php

namespace Interfaces;

interface PembayaranInterface {
    public function prosesBayar(): bool;
    public function getStatus(): string;
}