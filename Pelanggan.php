<?php
namespace Models;
use Models\User;

class Pelanggan extends User {
    private string $noHp = '';

    public function __construct() {
        parent::__construct();
        $this->role = 'pelanggan';
    }

    public function setNoHp(string $noHp): void { $this->noHp = $noHp; }
    public function getNoHp(): string { return $this->noHp; }

    public function getAllPelanggan(): array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE role = 'pelanggan' ORDER BY nama ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findOrCreate(string $nama, string $noHp): int {
        $namaBersih = trim($nama);
        $hpBersih = trim($noHp);

        $stmt = $this->db->prepare("SELECT id FROM users WHERE LOWER(nama) = LOWER(:nama) AND role = 'pelanggan' LIMIT 1");
        $stmt->execute([':nama' => $namaBersih]);
        $existing = $stmt->fetch();

        if ($existing) {
            if (!empty($hpBersih)) {
                $upd = $this->db->prepare("UPDATE users SET no_hp = :hp WHERE id = :id");
                $upd->execute([':hp' => $hpBersih, ':id' => $existing['id']]);
            }
            return (int)$existing['id'];
        }

        // Buat email unik otomatis jika pelanggan baru diinput saat booking
        $slug = preg_replace('/[^a-z0-9]+/', '.', strtolower($namaBersih));
        $slug = trim($slug, '.') ?: 'pelanggan';
        $emailDummy = $slug . '.' . time() . rand(10, 99) . '@futsalzone.local';

       $ins = $this->db->prepare("INSERT INTO users (nama, email, no_hp, role) VALUES (:nama, :email, :hp, :role)");
$ins->execute([
    ':nama'  => $namaBersih,
    ':email' => $emailDummy,
    ':hp'    => $hpBersih,
    ':role'  => 'pelanggan',
]);
        return (int)$this->db->lastInsertId();
    }
}
