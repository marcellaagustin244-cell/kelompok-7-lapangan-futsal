<?php
namespace Models;

use Core\BaseModel;
use Interfaces\PembayaranInterface;
use PDO;

class Pembayaran extends BaseModel implements PembayaranInterface {
    private int $id_pembayaran = 0;
    private string $metode = 'Transfer Bank';
    private float $jumlah = 0.0;
    private string $status = 'Belum Lunas';

    public function getIdPembayaran(): int {
        return $this->id_pembayaran;
    }

    public function setIdPembayaran(int $id_pembayaran): void {
        $this->id_pembayaran = $id_pembayaran;
    }

    public function getMetode(): string {
        return $this->metode;
    }

    public function setMetode(string $metode): void {
        $this->metode = $metode;
    }

    public function getJumlah(): float {
        return $this->jumlah;
    }

    public function setJumlah(float $jumlah): void {
        $this->jumlah = max(0.0, $jumlah);
    }

    public function setStatus(string $status): void {
        $this->status = $status;
    }

    public function prosesBayar(): bool {
       if ($this->jumlah <= 0 || $this->id_pembayaran <= 0) {
            return false;
        }
        $this->status = 'Lunas';
        return true;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function simpanPembayaran(int $bookingId, string $metode): bool {
        $this->metode = $metode;
       $sql = "INSERT INTO pembayaran (booking_id, metode_bayar, status_bayar) VALUES (:bid, :metode, :status_bayar)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':bid'          => $bookingId,
            ':metode'       => $metode,
            ':status_bayar' => $this->status,
        ]);
    }

    public function updateStatusPembayaran(int $bookingId, string $statusBayar): bool {
        $this->status = $statusBayar;

        $cek = $this->db->prepare("SELECT id FROM pembayaran WHERE booking_id = :bid");
        $cek->execute([':bid' => $bookingId]);

        if ($cek->fetch(PDO::FETCH_ASSOC)) {
            $sql = "UPDATE pembayaran SET status_bayar = :status_bayar WHERE booking_id = :bid";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':status_bayar' => $statusBayar,
                ':bid'          => $bookingId,
            ]);
        } else {
            $metodeBayar = $this->metode ?: 'Tunai di Kasir';
            $sql = "INSERT INTO pembayaran (booking_id, metode_bayar, status_bayar) VALUES (:bid, :metode, :status_bayar)";
            $stmt = $this->db->prepare($sql);
            return $stmt->execute([
                ':bid'          => $bookingId,
                ':metode'       => $metodeBayar,
                ':status_bayar' => $statusBayar,
            ]);
        }
    }

    public function getTableName(): string {
        return 'pembayaran';
    }
}