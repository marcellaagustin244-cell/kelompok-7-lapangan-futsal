<?php require __DIR__ . '/layout_header.php'; ?>

<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Panel Admin — Kelola Booking & Pembayaran</h4>
        <a href="index.php" class="btn btn-outline-secondary btn-sm">Ke Halaman Pelanggan</a>
    </div>

    <div class="table-responsive">

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="border rounded p-3 bg-light">
                <div class="text-muted small">Pendapatan Lunas</div>
                <div class="fs-5 fw-bold text-success">
                    Rp <?= number_format($pendapatanLunas ?? 0, 0, ',', '.') ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border rounded p-3 bg-light">
                <div class="text-muted small">Belum Lunas</div>
                <div class="fs-5 fw-bold text-warning">
                    Rp <?= number_format($pendapatanBelumLunas ?? 0, 0, ',', '.') ?>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="border rounded p-3 bg-light">
                <div class="text-muted small">Total Booking</div>
                <div class="fs-5 fw-bold text-dark">
                    <?= (int) ($totalTransaksi ?? 0) ?> transaksi
                </div>
            </div>
        </div>
    </div>
    
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Lapangan</th>
                    <th>Jadwal</th>
                    <th>Total</th>
                    <th>Ubah Status Booking & Bayar</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($bookings)): ?>
                    <?php foreach ($bookings as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['kode_booking'] ?? '') ?></td>
                            <td><?= htmlspecialchars($row['nama_pelanggan'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['nama_lapangan'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['tanggal_main'] ?? '') ?></td>
                            <td>Rp <?= number_format((float) ($row['total_harga'] ?? 0), 0, ',', '.') ?></td>
                            <td>
                                <form method="POST" action="index.php?action=update_status" class="d-flex flex-wrap gap-1">
                                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">

                                    <select name="status_booking" class="form-select form-select-sm w-auto">
                                        <?php foreach (['confirmed', 'selesai', 'batal'] as $st): ?>
                                            <option value="<?= $st ?>" <?= ($row['status_booking'] ?? '') === $st ? 'selected' : '' ?>>
                                                <?= strtoupper($st) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <select name="status_bayar" class="form-select form-select-sm w-auto">
                                        <?php foreach (['Belum Lunas', 'Lunas'] as $sb): ?>
                                            <option value="<?= $sb ?>" <?= ($row['status_bayar'] ?? '') === $sb ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($sb) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="submit" class="btn btn-sm btn-success">Simpan</button>
                                </form>
                            </td>
                            <td class="text-center">
                                <a href="index.php?action=edit&id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="index.php?action=delete&id=<?= (int) $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus booking ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">Belum ada data booking.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/layout_footer.php'; ?>