<?php require __DIR__ . '/layout_header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card p-4">
            <h5 class="fw-bold mb-3">
                <i class="bi bi-journal-plus me-2 text-success"></i>
                <?= $booking ? 'Edit Reservasi Lapangan' : 'Form Booking Lapangan Futsal' ?>
            </h5>

            <form method="POST" action="<?= $actionUrl ?>">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Pelanggan Terdaftar</label>
                    <select name="pelanggan_id" class="form-select">
                        <option value="">-- Pilih dari daftar (atau isi pelanggan baru di bawah) --</option>
                        <?php foreach ($pelanggans as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= ($booking && $booking['pelanggan_id'] == $p['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($p['nama']) ?> (<?= htmlspecialchars($p['no_hp']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row bg-light p-3 rounded mb-3 border">
                    <div class="col-12 mb-2">
                        <small class="fw-semibold text-success">Atau Input Pelanggan Baru (Otomatis Tersimpan)</small>
                    </div>
                    <div class="col-md-7 mb-2 mb-md-0">
                        <input type="text" name="nama_pelanggan_baru" class="form-control" placeholder="Nama lengkap pelanggan / tim baru">
                    </div>
                    <div class="col-md-5">
                        <input type="text" name="no_hp_baru" class="form-control" placeholder="No. HP (cth: 08123456789)">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Pilih Lapangan</label>
                    <select name="lapangan_id" class="form-select" required>
                        <option value="">-- Pilih Lapangan --</option>
                        <?php foreach ($lapangans as $l): ?>
                            <option value="<?= $l['id'] ?>" <?= ($booking && $booking['lapangan_id'] == $l['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($l['nama_lapangan']) ?> [<?= strtoupper($l['jenis_lantai']) ?>] - Rp <?= number_format($l['harga_per_jam'], 0, ',', '.') ?>/jam
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Tanggal Main</label>
                        <input type="date" name="tanggal_main" class="form-control" value="<?= $booking['tanggal_main'] ?? date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" value="<?= isset($booking['jam_mulai']) ? substr($booking['jam_mulai'], 0, 5) : '18:00' ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-semibold">Durasi (Jam)</label>
                        <input type="number" name="durasi_jam" class="form-control" min="1" max="12" value="<?= $booking['durasi_jam'] ?? 1 ?>" required>
                    </div>
                </div>

                <?php if (!$booking): ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Metode Pembayaran</label>
                        <select name="metode_bayar" class="form-select">
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="Tunai">Tunai di Kasir</option>
                        </select>
                    </div>
                <?php else: ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Booking</label>
                        <select name="status_booking" class="form-select">
                            <option value="confirmed" <?= $booking['status_booking'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                            <option value="pending" <?= $booking['status_booking'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                            <option value="selesai" <?= $booking['status_booking'] === 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option value="batal" <?= $booking['status_booking'] === 'batal' ? 'selected' : '' ?>>Batal</option>
                        </select>
                    </div>
                <?php endif; ?>

                <div class="d-flex justify-content-between mt-4">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success px-4">Simpan Reservasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require __DIR__ . '/layout_footer.php'; ?>
