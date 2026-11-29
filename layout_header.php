<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FutsalZone OOP - Sistem Penyewaan Lapangan Futsal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar-brand { font-weight: 700; letter-spacing: 0.5px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-trophy-fill me-2"></i>FutsalZone OOP</a>
        <span class="navbar-text text-white small">Sistem Informasi Penyewaan Lapangan Futsal</span>

        <div class="d-flex align-items-center gap-2 ms-auto">

            <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
    <a href="index.php?action=admin" class="btn btn-warning btn-sm">Kelola Admin</a>
<?php endif; ?>

    <?php if (!empty($_SESSION['user_id'])): ?>
        <span class="text-white small">
            Halo, <strong><?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?></strong>
            (<?= htmlspecialchars($_SESSION['role'] ?? '') ?>)
        </span>
        <a href="index.php?action=logout" class="btn btn-outline-light btn-sm">Logout</a>
    <?php else: ?>
        <a href="index.php?action=login" class="btn btn-light btn-sm">Login</a>
    <?php endif; ?>
</div>

    </div>
</nav>
<div class="container">
    <?php if (isset($_SESSION['flash_success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($_SESSION['flash_success']); unset($_SESSION['flash_success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash_error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($_SESSION['flash_error']); unset($_SESSION['flash_error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
