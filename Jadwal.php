<?php
namespace Models;

use Core\BaseModel;
use PDO;

class Jadwal extends BaseModel {
    private int $id_jadwal = 0;
    private string $tanggal = '';
    private string $jam_mulai = '';
    private string $jam_selesai = '';
    private string $status = 'tersedia';

    public function getIdJadwal(): int {
        return $this->id_jadwal;
    }

    public function setIdJadwal(int $id_jadwal): void {
        $this->id_jadwal = $id_jadwal;
    }

    public function getTanggal(): string {
        return $this->tanggal;
    }

    public function setTanggal(string $tanggal): void {
        $this->tanggal = $tanggal;
    }

    public function getJamMulai(): string {
        return $this->jam_mulai;
    }

    public function setJamMulai(string $jam_mulai): void {
        $this->jam_mulai = $jam_mulai;
    }

    public function getJamSelesai(): string {
        return $this->jam_selesai;
    }

    public function setJamSelesai(string $jam_selesai): void {
        $this->jam_selesai = $jam_selesai;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function setStatus(string $status): void {
        $this->status = $status;
    }

    public function cekTersedia(int $lapanganId = 0): bool {
        if ($this->status === 'terbooking' || $this->status === 'tidak tersedia') {
            return false;
        }

        if ($lapanganId > 0 && $this->tanggal !== '' && $this->jam_mulai !== '') {
         $sql = "SELECT COUNT(*) FROM bookings
                 WHERE lapangan_id = :lid
                   AND tanggal_main = :tgl
                   AND jam_mulai = :jam
                   AND status_booking != 'batal'";
         $stmt = $this->db->prepare($sql);
         $stmt->execute([
             ':lid' => $lapanganId,
             ':tgl' => $this->tanggal,
             ':jam' => $this->jam_mulai,
         ]);
         $jumlah = (int) $stmt->fetchColumn();
         return $jumlah === 0;
     }

        return true;
    }

    public function getTableName(): string {
        return 'jadwal';
    }
}