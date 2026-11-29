<?php
namespace Models;

use Core\BaseModel;
use Interfaces\HitungBiayaInterface;
use Models\LapanganVinyl;
use Models\LapanganSintetis;

abstract class Lapangan extends BaseModel implements HitungBiayaInterface {
    protected int $id_lapangan = 0;
    protected string $nama_lapangan = '';
    protected float $harga_per_jam = 0.0;

    public function getIdLapangan(): int {
        return $this->id_lapangan;
    }

    public function setIdLapangan(int $id_lapangan): void {
        $this->id_lapangan = $id_lapangan;
    }

    public function getNamaLapangan(): string {
        return $this->nama_lapangan;
    }

    public function setNamaLapangan(string $nama_lapangan): void {
        $this->nama_lapangan = $nama_lapangan;
    }

    public function getHargaPerJam(): float {
        return $this->harga_per_jam;
    }

    public function setHargaPerJam(float $harga_per_jam): void {
        $this->harga_per_jam = $harga_per_jam;
    }

    public function hitungBiaya(int $durasi): float {
        $jam = max(1, $durasi);
        return $this->harga_per_jam * $jam;
    }

    abstract public function getJenis(): string;

    public function getAllLapangan(): array {
        $stmt = $this->db->query("SELECT * FROM lapangan ORDER BY id ASC");
        return $stmt ? $stmt->fetchAll(\PDO::FETCH_ASSOC) : [];
    }

    public function findById(int $id): ?Lapangan {
        $stmt = $this->db->prepare("SELECT * FROM lapangan WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$row) {
            return null;
        }

        $jenis = strtolower((string) ($row['jenis'] ?? $row['tipe'] ?? 'vinyl'));
        $obj = str_contains($jenis, 'sintetis')
            ? new LapanganSintetis()
            : new LapanganVinyl();

        if (isset($row['harga_per_jam'])) {
            $obj->setHargaPerJam((float) $row['harga_per_jam']);
        }
        if (isset($row['nama_lapangan'])) {
            $obj->setNamaLapangan((string) $row['nama_lapangan']);
        } elseif (isset($row['nama'])) {
            $obj->setNamaLapangan((string) $row['nama']);
        }

        return $obj;
    }

    public function hitungTarifSewa(int $durasiJam): float {
        return $this->hitungBiaya($durasiJam);
    }
    public function getTableName(): string {
     return 'lapangan';
 }
}