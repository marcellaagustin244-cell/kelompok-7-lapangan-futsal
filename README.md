# Sistem Penyewaan Lapangan Futsal (FutsalZone OOP)

Aplikasi web penyewaan dan reservasi lapangan futsal berbasis **PHP (Object-Oriented Programming)** dan **PDO (Prepared Statement)** dengan basis data relasional (`db_futsal_oop`). Proyek ini dirancang untuk mengelola data transaksi penyewaan lapangan, mencegah bentrok jadwal bermain, serta memantau status pembayaran secara terstruktur.

## Fitur Utama
- **Daftar & Pencarian Reservasi:** Menampilkan daftar transaksi reservasi lengkap beserta informasi kode booking, pelanggan, jenis lapangan (`SINTETIS` dan `VINYL`), jadwal main, durasi, rincian biaya, status pembayaran, serta fitur pencarian berdasarkan nama atau kode booking.
- **Form Pemesanan Lapangan (`booking_form.php`):** Mendukung pemilihan pelanggan terdaftar maupun input data pelanggan/tim baru yang tersimpan otomatis, pemilihan lapangan, penentuan tanggal, jam mulai, durasi, serta metode pembayaran (`QRIS`, `Transfer Bank`, `Tunai`).
- **Validasi & Custom Exception:** Menerapkan pengecekan input dan ketersediaan slot waktu menggunakan `ValidasiInputException` dan `JadwalBentrokException` untuk mencegah pemesanan ganda pada lapangan dan rentang waktu yang sama.
- **Panel Admin (`admin_dashboard.php`):** Menyediakan ringkasan metrik pendapatan lunas, belum lunas, dan total booking, serta kontrol pengelolaan status booking/pembayaran dan aksi edit maupun hapus transaksi.
- **Penerapan Konsep OOP:** Mengimplementasikan *interface* (`HitungBiayaInterface`, `PembayaranInterface`), *abstract class* (`Akun`, `Lapangan`), *inheritance* (`Admin`, `Penyewa`, `LapanganVinyl`, `LapanganSintetis`), *polymorphism*, *encapsulation*, dan *exception handling*.

## Struktur Direktori
```text
futsal-oop/
├── config/          # Konfigurasi aplikasi dan koneksi basis data PDO
├── controllers/     # Pengatur alur permintaan pengguna dan logika proses (misalnya BookingController.php)
├── core/            # Komponen inti aplikasi
├── exceptions/      # Kelas custom exception (JadwalBentrokException, ValidasiInputException)
├── interfaces/      # Kontrak interface (HitungBiayaInterface, PembayaranInterface)
├── models/          # Model domain dan entitas OOP
├── views/           # Antarmuka pengguna (booking_form.php, admin_dashboard.php, layout, dll.)
├── database.sql     # Skrip struktur tabel dan basis data relasional
└── index.php        # Titik masuk utama aplikasi
```

## Struktur Basis Data (`db_futsal_oop`)
1. **`users`**: Menyimpan data akun pengguna dengan peran `admin` dan `pelanggan`.
2. **`lapangan`**: Menyimpan data lapangan futsal beserta jenis lantai (`sintetis` atau `vinyl`), tarif per jam, dan status ketersediaan.
3. **`bookings`**: Menyimpan data transaksi reservasi meliputi kode booking, pelanggan, lapangan, tanggal main, jam mulai, durasi jam, total harga, dan status booking.
4. **`pembayaran`**: Menyimpan detail metode pembayaran (`Transfer Bank`, `QRIS`, `Tunai`), status pembayaran (`Belum Lunas`, `Lunas`), serta tanggal pembayaran.

## Cara Menjalankan di Lingkungan Lokal
1. Salin folder proyek `futsal-oop` ke dalam direktori root server lokal Anda (misalnya `C:\laragon\www\futsal-oop` atau `C:\xampp\htdocs\futsal-oop`).
2. Jalankan layanan **Apache** dan **MySQL** melalui panel kontrol server lokal.
3. Buka **phpMyAdmin** (atau klien MySQL lainnya), buat basis data baru bernama `db_futsal_oop`, lalu impor berkas `database.sql`.
4. Sesuaikan konfigurasi host, nama database, username, dan password pada berkas koneksi di dalam folder `config/`.
5. Akses aplikasi melalui browser dengan membuka alamat `http://localhost/futsal-oop` (atau virtual host yang telah dikonfigurasi).

## Rencana Pengembangan Lanjutan
- Penambahan modul **`Perlengkapan`** dan **`DetailSewa`** untuk mendukung penyewaan perlengkapan tambahan futsal (seperti bola, rompi, atau perlengkapan kiper) dalam satu transaksi terpadu.
- Penambahan pencatatan riwayat perubahan status transaksi serta filter lanjutan pada halaman administrasi.
