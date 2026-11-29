<?php
session_start();

// Autoloader sederhana untuk folder proyek
$isLoggedIn = !empty($_SESSION['user_id']);
$userRole   = $_SESSION['role'] ?? null; // 'admin' atau 'pelanggan'
$isAdmin    = ($isLoggedIn && $userRole === 'admin');
spl_autoload_register(function ($class) {
    $prefixMap = [
        'Config'      => __DIR__ . '/config/',
        'Core'        => __DIR__ . '/core/',
        'Exceptions'  => __DIR__ . '/exceptions/',
        'Models'      => __DIR__ . '/models/',
        'Controllers' => __DIR__ . '/controllers/',
        
        'Config'      => __DIR__ . '/config/',
        'Core'        => __DIR__ . '/core/',
        'Exceptions'  => __DIR__ . '/exceptions/',
        'Models'      => __DIR__ . '/models/',
        'Controllers' => __DIR__ . '/controllers/',
        'Interfaces'  => __DIR__ . '/interfaces/',
    
    ];

    foreach ($prefixMap as $prefix => $baseDir) {
        $nsPrefix = $prefix . '\\';
        if (strpos($class, $nsPrefix) === 0) {
            $relativeClass = substr($class, strlen($nsPrefix));
            $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
            if (file_exists($file)) {
                require $file;
            }
        }
    }
});

use Controllers\BookingController;

$controller = new BookingController();
$action = $_GET['action'] ?? 'index';

// --- LOGOUT ---
if ($action === 'logout') {
    session_unset();
    session_destroy();
    header('Location: index.php');
    exit;
}

// --- PROSES SUBMIT LOGIN ---
$loginError = null;
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && $action === 'login') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $db   = \Config\Database::getInstance()->getConnection(); // sesuaikan jika nama class/method Database berbeda
    $stmt = $db->prepare('SELECT id, nama, email, password, role FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(\PDO::FETCH_ASSOC);

    $passwordCocok = $user && (
        !empty($user['password'])
            ? password_verify($password, $user['password'])
            : ($password === '123456')
    );

    if ($passwordCocok) {
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['nama']    = $user['nama'];
        $_SESSION['role']    = $user['role'];

        $tujuan = $_SESSION['redirect_after_login'] ?? 'index.php';
        unset($_SESSION['redirect_after_login']);
        header('Location: ' . $tujuan);
        exit;
    }

    $loginError = 'Email atau password salah.';
}

$isAdmin = (!empty($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'admin');

// --- UPDATE STATUS BOOKING & PEMBAYARAN (KHUSUS ADMIN) ---
if ($action === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$isAdmin) {
        $_SESSION['flash_error'] = 'Akses khusus admin.';
        header('Location: index.php');
        exit;
    }

    $id            = (int) ($_POST['id'] ?? 0);
    $statusBooking = $_POST['status_booking'] ?? 'confirmed';
    $statusBayar   = $_POST['status_bayar'] ?? 'Lunas';

    $db = \Config\Database::getInstance()->getConnection();

    $stmtBooking = $db->prepare('UPDATE bookings SET status_booking = :status_booking WHERE id = :id');
    $stmtBooking->execute([
        ':status_booking' => $statusBooking,
        ':id'             => $id,
    ]);

    $pembayaranModel = new \Models\Pembayaran($db);
    $pembayaranModel->updateStatusPembayaran($id, $statusBayar);

    $_SESSION['flash_success'] = 'Status booking & pembayaran berhasil diperbarui.';
    header('Location: index.php?action=admin');
    exit;
}

// --- HALAMAN PANEL ADMIN ---
if ($action === 'admin') {
    if (!$isAdmin) {
        $_SESSION['flash_error'] = 'Silakan login sebagai admin untuk mengakses halaman ini.';
        header('Location: index.php?action=login');
        exit;
    }

    $db = \Config\Database::getInstance()->getConnection();
    $sql = "SELECT b.*, l.nama_lapangan, u.nama AS nama_pelanggan, p.status_bayar, p.metode_bayar
            FROM bookings b
            LEFT JOIN lapangan l ON b.lapangan_id = l.id
            LEFT JOIN users u ON b.pelanggan_id = u.id
            LEFT JOIN pembayaran p ON p.booking_id = b.id
            ORDER BY b.id DESC";
    $bookings = $db->query($sql)->fetchAll(\PDO::FETCH_ASSOC);

    $pendapatanLunas = 0;
    $pendapatanBelumLunas = 0;
    $totalTransaksi = count($bookings);

    foreach ($bookings as $b) {
        $harga = (float) ($b['total_harga'] ?? 0);
        $statusBayar = $b['status_bayar'] ?? 'Belum Lunas';
        $statusBooking = $b['status_booking'] ?? '';

        if ($statusBooking === 'batal') {
            continue;
        }

        if ($statusBayar === 'Lunas') {
            $pendapatanLunas += $harga;
        } else {
            $pendapatanBelumLunas += $harga;
        }
    }

    require __DIR__ . '/views/admin_dashboard.php';
    exit;
}

// --- TAMPILKAN HALAMAN LOGIN ---
if ($action === 'login') {
    require_once __DIR__ . '/views/login.php';
    exit;
}

// --- WAJIB LOGIN SAAT MAU BOOKING BARU / SIMPAN BOOKING ---
if (in_array($action, ['create', 'store'], true) && !$isLoggedIn) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    header('Location: index.php?action=login');
    exit;
}

// --- KHUSUS ADMIN SAAT EDIT / UPDATE / DELETE ---
if (in_array($action, ['edit', 'update', 'delete'], true)) {
    if (!$isLoggedIn) {
        $_SESSION['redirect_after_login'] = 'index.php';
        header('Location: index.php?action=login');
        exit;
    }
    if (!$isAdmin) {
        http_response_code(403);
        die('Akses ditolak: fitur ini khusus Admin.');
    }
}

match ($action) {
    'create' => $controller->create(),
    'store'  => $controller->store(),
    'edit'   => $controller->edit(),
    'update' => $controller->update(),
    'delete' => $controller->delete(),
    default  => $controller->index(),
};
