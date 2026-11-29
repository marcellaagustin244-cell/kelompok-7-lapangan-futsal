<?php
namespace Controllers;

use Models\Booking;
use Models\Lapangan;
use Models\LapanganVinyl;
use Models\Pelanggan;
use Exceptions\JadwalBentrokException;
use Exceptions\ValidasiInputException;
use Exception;

class BookingController {
    private Booking $bookingModel;
    private Lapangan $lapanganModel;
    private Pelanggan $pelangganModel;

    public function __construct() {
        $this->bookingModel = new Booking();
       $this->lapanganModel = new LapanganVinyl();
        $this->pelangganModel = new Pelanggan();
    }

    public function index(): void {
        $keyword = $_GET['search'] ?? '';
        $bookings = $this->bookingModel->getAll($keyword);
        $lapangans = $this->lapanganModel->getAllLapangan();
        require __DIR__ . '/../views/booking_list.php';
    }

    public function create(): void {
        $lapangans = $this->lapanganModel->getAllLapangan();
        $pelanggans = $this->pelangganModel->getAllPelanggan();
        $booking = null;
        $actionUrl = 'index.php?action=store';
        require __DIR__ . '/../views/booking_form.php';
    }

    public function store(): void {
        try {
            $pelangganId = (int)($_POST['pelanggan_id'] ?? 0);
            $namaBaru    = trim($_POST['nama_pelanggan_baru'] ?? '');
            $noHpBaru    = trim($_POST['no_hp_baru'] ?? '');

            if ($namaBaru !== '') {
                $pelangganId = $this->pelangganModel->findOrCreate($namaBaru, $noHpBaru);
            }

            if ($pelangganId <= 0) {
                throw new ValidasiInputException("Pilih pelanggan dari daftar atau ketik nama pelanggan baru.");
            }

            $this->bookingModel->setAttributes(
                $pelangganId,
                (int)$_POST['lapangan_id'],
                $_POST['tanggal_main'],
                $_POST['jam_mulai'],
                (int)$_POST['durasi_jam'],
                'confirmed'
            );
            $metode = $_POST['metode_bayar'] ?? 'QRIS';
            $this->bookingModel->create($metode);

            $_SESSION['flash_success'] = "Reservasi lapangan futsal berhasil ditambahkan!";
            header("Location: index.php");
            exit;
        } catch (JadwalBentrokException | ValidasiInputException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
            header("Location: index.php?action=create");
            exit;
        } catch (Exception $e) {
            $_SESSION['flash_error'] = "Terjadi kesalahan sistem: " . $e->getMessage();
            header("Location: index.php?action=create");
            exit;
        }
    }

    public function edit(): void {
        $id = (int)($_GET['id'] ?? 0);
        $booking = $this->bookingModel->getById($id);
        if (!$booking) {
            $_SESSION['flash_error'] = "Data booking tidak ditemukan.";
            header("Location: index.php");
            exit;
        }
        $lapangans = $this->lapanganModel->getAllLapangan();
        $pelanggans = $this->pelangganModel->getAllPelanggan();
        $actionUrl = "index.php?action=update&id={$id}";
        require __DIR__ . '/../views/booking_form.php';
    }

    public function update(): void {
        $id = (int)($_GET['id'] ?? 0);
        try {
            $pelangganId = (int)($_POST['pelanggan_id'] ?? 0);
            $namaBaru    = trim($_POST['nama_pelanggan_baru'] ?? '');
            $noHpBaru    = trim($_POST['no_hp_baru'] ?? '');

            if ($namaBaru !== '') {
                $pelangganId = $this->pelangganModel->findOrCreate($namaBaru, $noHpBaru);
            }

            if ($pelangganId <= 0) {
                throw new ValidasiInputException("Pilih pelanggan dari daftar atau ketik nama pelanggan baru.");
            }

            $this->bookingModel->setAttributes(
                $pelangganId,
                (int)$_POST['lapangan_id'],
                $_POST['tanggal_main'],
                $_POST['jam_mulai'],
                (int)$_POST['durasi_jam'],
                $_POST['status_booking']
            );
            $this->bookingModel->update($id);

            $_SESSION['flash_success'] = "Data reservasi berhasil diperbarui!";
            header("Location: index.php");
            exit;
        } catch (JadwalBentrokException | ValidasiInputException $e) {
            $_SESSION['flash_error'] = $e->getMessage();
            header("Location: index.php?action=edit&id={$id}");
            exit;
        }
    }

    public function delete(): void {
        $id = (int)($_GET['id'] ?? 0);
        $this->bookingModel->delete($id);
        $_SESSION['flash_success'] = "Data reservasi berhasil dihapus.";
        header("Location: index.php");
        exit;
    }
}
