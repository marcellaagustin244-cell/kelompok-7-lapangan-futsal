<?php
namespace Models;

use Core\BaseModel;
use Core\ReservableInterface;
use Core\ExportableInterface;
use Exceptions\JadwalBentrokException;
use Exceptions\ValidasiInputException;
use Models\LapanganVinyl;
use Models\Lapangan;

class Booking extends BaseModel implements ReservableInterface, ExportableInterface {
    private int $pelangganId;
    private int $lapanganId;
    private string $tanggalMain;
    private string $jamMulai;
    private int $durasiJam;
    private float $totalHarga = 0;
    private string $statusBooking = 'confirmed';
    private ?Lapangan $lapanganObj = null;

    public function getTableName(): string {
        return 'bookings';
    }

    public function setAttributes(int $pelangganId, int $lapanganId, string $tanggalMain, string $jamMulai, int $durasiJam, string $status = 'confirmed'): void {
        if ($durasiJam < 1 || $durasiJam > 12) {
            throw new ValidasiInputException("Durasi sewa harus antara 1 hingga 12 jam.");
        }
        if (empty($tanggalMain) || empty($jamMulai)) {
            throw new ValidasiInputException("Tanggal main dan jam mulai wajib diisi.");
        }

        $this->pelangganId = $pelangganId;
        $this->lapanganId = $lapanganId;
        $this->tanggalMain = $tanggalMain;
        $this->jamMulai = $jamMulai;
        $this->durasiJam = $durasiJam;
        $this->statusBooking = $status;

       $lapanganModel = new LapanganVinyl();
        $this->lapanganObj = $lapanganModel->findById($lapanganId);
        if (!$this->lapanganObj) {
            throw new ValidasiInputException("Lapangan tidak ditemukan.");
        }

        $this->totalHarga = $this->hitungTotalBiaya();
    }

    public function hitungTotalBiaya(): float {
        return $this->lapanganObj->hitungTarifSewa($this->durasiJam);
    }

    public function validasiJadwal(): bool {
        // Cek bentrok jadwal menggunakan PDO Prepared Statement
        $sql = "SELECT b.id, l.nama_lapangan FROM bookings b
                JOIN lapangan l ON b.lapangan_id = l.id
                WHERE b.lapangan_id = :lapangan_id
                AND b.tanggal_main = :tanggal
                AND b.status_booking != 'batal'
                AND (:id IS NULL OR b.id != :id_exclude)
                AND (
                    (:jam_mulai >= b.jam_mulai AND :jam_mulai2 < ADDTIME(b.jam_mulai, SEC_TO_TIME(b.durasi_jam * 3600)))
                    OR
                    (ADDTIME(:jam_mulai3, SEC_TO_TIME(:durasi * 3600)) > b.jam_mulai AND :jam_mulai4 <= b.jam_mulai)
                )";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':lapangan_id' => $this->lapanganId,
            ':tanggal' => $this->tanggalMain,
            ':id' => $this->id ?? null,
                ':id_exclude' => $this->id ?? 0,
            ':jam_mulai' => $this->jamMulai,
            ':jam_mulai2' => $this->jamMulai,
            ':jam_mulai3' => $this->jamMulai,
            ':durasi' => $this->durasiJam,
            ':jam_mulai4' => $this->jamMulai
        ]);

        $bentrok = $stmt->fetch();
        if ($bentrok) {
            throw new JadwalBentrokException($bentrok['nama_lapangan'], $this->tanggalMain, $this->jamMulai);
        }
        return true;
    }

    // CREATE
    public function create(string $metodeBayar = 'QRIS'): bool {
        $this->validasiJadwal();
        $kodeBooking = 'BKG-' . date('Ymd') . rand(100, 999);

        $sql = "INSERT INTO bookings (kode_booking, pelanggan_id, lapangan_id, tanggal_main, jam_mulai, durasi_jam, total_harga, status_booking)
                VALUES (:kode, :pid, :lid, :tgl, :jam, :durasi, :total, :status)";
        $stmt = $this->db->prepare($sql);
        $sukses = $stmt->execute([
            ':kode' => $kodeBooking,
            ':pid' => $this->pelangganId,
            ':lid' => $this->lapanganId,
            ':tgl' => $this->tanggalMain,
            ':jam' => $this->jamMulai,
            ':durasi' => $this->durasiJam,
            ':total' => $this->totalHarga,
            ':status' => $this->statusBooking
        ]);

        if ($sukses) {
            $bookingId = (int)$this->db->lastInsertId();
            $pembayaran = new Pembayaran();
            $pembayaran->simpanPembayaran($bookingId, $metodeBayar);
        }
        return $sukses;
    }

    // READ ALL
    public function getAll(string $keyword = ''): array {
        $sql = "SELECT b.*, u.nama AS nama_pelanggan, u.no_hp, l.nama_lapangan, l.jenis_lantai, p.metode_bayar, p.status_bayar
                FROM bookings b
                JOIN users u ON b.pelanggan_id = u.id
                JOIN lapangan l ON b.lapangan_id = l.id
                LEFT JOIN pembayaran p ON p.booking_id = b.id
                WHERE u.nama LIKE :kw1 OR b.kode_booking LIKE :kw2 OR l.nama_lapangan LIKE :kw3
                ORDER BY b.tanggal_main DESC, b.jam_mulai ASC";
        $stmt = $this->db->prepare($sql);
        $search = "%{$keyword}%";
        $stmt->execute([':kw1' => $search, ':kw2' => $search, ':kw3' => $search]);
        return $stmt->fetchAll();
    }

    // READ BY ID
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare("SELECT * FROM bookings WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    // UPDATE
    public function update(int $id): bool {
        $this->setId($id);
        $this->validasiJadwal();

        $sql = "UPDATE bookings SET 
                pelanggan_id = :pid, 
                lapangan_id = :lid, 
                tanggal_main = :tgl, 
                jam_mulai = :jam, 
                durasi_jam = :durasi, 
                total_harga = :total, 
                status_booking = :status
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':pid' => $this->pelangganId,
            ':lid' => $this->lapanganId,
            ':tgl' => $this->tanggalMain,
            ':jam' => $this->jamMulai,
            ':durasi' => $this->durasiJam,
            ':total' => $this->totalHarga,
            ':status' => $this->statusBooking,
            ':id' => $id
        ]);
    }

    // DELETE
    public function delete(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM bookings WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function toArray(): array {
        return [
            'pelanggan_id' => $this->pelangganId,
            'lapangan_id' => $this->lapanganId,
            'tanggal_main' => $this->tanggalMain,
            'jam_mulai' => $this->jamMulai,
            'durasi_jam' => $this->durasiJam,
            'total_harga' => $this->totalHarga
        ];
    }
}
