<?php require __DIR__ . '/layout_header.php'; ?>

<!-- Info Tarif Polymorphism -->
<div class="row mb-4">
    <?php foreach ($lapangans as $lap): ?>
        <div class="col-md-4 mb-2">
            <div class="card p-3 h-100 border-start border-4 <?= $lap['jenis_lantai'] === 'vinyl' ? 'border-primary' : 'border-success' ?>">
                <div class="d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-1"><?= htmlspecialchars($lap['nama_lapangan']) ?></h6>
                    <span class="badge <?= $lap['jenis_lantai'] === 'vinyl' ? 'bg-primary' : 'bg-success' ?> text-uppercase">
                        <?= htmlspecialchars($lap['jenis_lantai']) ?>
                    </span>
                </div>
                <div class="text-muted small mb-2">
                    <?= $lap['jenis_lantai'] === 'vinyl' ? 'Diskon 10% jika sewa ≥ 3 jam' : '+Biaya perawatan rumput Rp 10.000' ?>
                </div>
                <div class="fw-bold text-dark">Rp <?= number_format($lap['harga_per_jam'], 0, ',', '.') ?> / jam</div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <h5 class="fw-bold mb-0"><i class="bi bi-calendar-check me-2 text-success"></i>Daftar Reservasi Lapangan</h5>
        <div class="d-flex gap-2">
            <form class="d-flex" method="GET" action="index.php">
                <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Cari nama / kode..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
                <button class="btn btn-outline-success btn-sm" type="submit">Cari</button>
            </form>
            <a href="index.php?action=create" class="btn btn-success btn-sm"><i class="bi bi-plus-lg me-1"></i>Booking Baru</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Pelanggan</th>
                    <th>Lapangan</th>
                    <th>Jadwal Main</th>
                    <th>Durasi</th>
                    <th>Total Biaya</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data reservasi.</td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $row): ?>
                        <tr>
                            <td><span class="fw-bold text-success"><?= htmlspecialchars($row['kode_booking']) ?></span></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($row['nama_pelanggan']) ?></div>
                                <small class="text-muted"><?= htmlspecialchars($row['no_hp']) ?></small>
                            </td>
                            <td>
                                <?= htmlspecialchars($row['nama_lapangan']) ?>
                                <br><span class="badge bg-secondary"><?= strtoupper($row['jenis_lantai']) ?></span>
                            </td>
                            <td>
                                <?= date('d M Y', strtotime($row['tanggal_main'])) ?><br>
                                <small class="text-muted"><i class="bi bi-clock"></i> <?= substr($row['jam_mulai'], 0, 5) ?> WIB</small>
                            </td>
                            <td><?= $row['durasi_jam'] ?> Jam</td>
                            <td class="fw-bold">
                                Rp <?= number_format($row['total_harga'], 0, ',', '.') ?><br>
                                <small class="text-success"><?= htmlspecialchars($row['metode_bayar'] ?? 'Tunai') ?> (<?= htmlspecialchars($row['status_bayar'] ?? 'Lunas') ?>)</small>
                            </td>
                            <td>
                                <?php
                                $badge = match($row['status_booking']) {
                                    'confirmed' => 'bg-success',
                                    'selesai' => 'bg-primary',
                                    'batal' => 'bg-danger',
                                    default => 'bg-warning text-dark'
                                };
                                ?>
                                <span class="badge <?= $badge ?>"><?= strtoupper($row['status_booking']) ?></span>
                            </td>
                            <td class="text-center">
    <?php if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="index.php?action=edit&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="index.php?action=delete&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus booking ini?')">Hapus</a>

        
    <?php else: ?>
        <span class="text-muted small">-</span>
    <?php endif; ?>
</td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/layout_footer.php'; ?>
