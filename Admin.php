<?php
namespace Models;
use Models\Akun;

use PDO;

class Admin extends Akun {
    protected int $id_admin = 0;
    protected string $hak_akses = 'penuh';

    public function getIdAdmin(): int {
        return $this->id_admin;
    }

    public function setIdAdmin(int $id_admin): void {
        $this->id_admin = $id_admin;
    }

    public function getHakAkses(): string {
        return $this->hak_akses;
    }

    public function setHakAkses(string $hak_akses): void {
        $this->hak_akses = $hak_akses;
    }

    public function kelolaLapangan(): void {
        // Method domain sesuai class diagram untuk pengelolaan data lapangan
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['admin_menu'] = 'lapangan';
    }

    public function kelolaJadwal(): void {
        // Method domain sesuai class diagram untuk pengelolaan jadwal & booking
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['admin_menu'] = 'jadwal';
    }

    public function getSemuaBooking(): array {
        $sql = "SELECT b.*, u.nama AS nama_pelanggan, l.nama_lapangan, p.status_bayar, p.metode_bayar
                FROM bookings b
                LEFT JOIN users u ON b.pelanggan_id = u.id
                LEFT JOIN lapangan l ON b.lapangan_id = l.id
                LEFT JOIN pembayaran p ON p.booking_id = b.id
                ORDER BY b.id DESC";
        $stmt = $this->db->query($sql);
        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    }
}