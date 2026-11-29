<?php

namespace Models;

use Core\BaseModel;

class User extends BaseModel {
    protected string $nama;
    protected string $email;
    protected string $role;

    public function getTableName(): string {
        return 'users';
    }

    public function getNama(): string { return $this->nama; }
    public function setNama(string $nama): void { $this->nama = $nama; }
    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): void { $this->email = $email; }
    public function getRole(): string { return $this->role; }

    public function setRole(string $role): void {
        $this->role = $role;
    }

    public function isAdmin(): bool {
        return strtolower($this->role ?? '') === 'admin';
    }

    public function isPelanggan(): bool {
        return strtolower($this->role ?? '') === 'pelanggan';
    }
}