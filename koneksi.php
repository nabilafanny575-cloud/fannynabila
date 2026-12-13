<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = 'localhost'; $user = 'root'; $password = ''; $database = 'db_ecommerce';
try {
    $koneksi = new mysqli($host, $user, $password, $database);
    $koneksi->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa pengaturan di koneksi.php dan pastikan db_ecommerce sudah diimpor.');
}
function rupiah(int|float|string $angka): string { return 'Rp ' . number_format((float)$angka, 0, ',', '.'); }
function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function csrf_token(): string { return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32)); }
function csrf_check(): void {
    if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'] ?? '', (string)$_POST['csrf_token'])) {
        http_response_code(419); exit('Sesi formulir tidak valid. Silakan kembali dan coba lagi.');
    }
}
function cart_count(): int { return array_sum(array_map('intval', $_SESSION['keranjang'] ?? [])); }
function flash(string $message, string $type = 'success'): void { $_SESSION['flash'] = ['message'=>$message,'type'=>$type]; }
function show_flash(): void {
    if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; unset($_SESSION['flash']);
        echo '<div class="alert alert-'.e($f['type']).' alert-dismissible fade show" role="alert">'.e($f['message']).'<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>'; }
}
function page_start(string $title, string $active = ''): void { ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> · Fannystore</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head><body>
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top border-bottom"><div class="container"><a class="navbar-brand fw-bold" href="index.php"><span class="brand-mark">F</span> fannystore<span class="text-primary">.</span></a><button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navMain" aria-label="Buka menu"><span class="navbar-toggler-icon"></span></button><div class="collapse navbar-collapse" id="navMain"><div class="navbar-nav ms-auto align-items-lg-center gap-lg-2"><a class="nav-link <?= $active==='home'?'active':'' ?>" href="index.php">Beranda</a><a class="nav-link <?= $active==='admin'?'active':'' ?>" href="admin.php">Admin</a><a class="btn btn-dark btn-sm rounded-pill px-3" href="keranjang.php"><i class="bi bi-bag me-1"></i> Keranjang <span class="badge text-bg-primary ms-1"><?= cart_count() ?></span></a></div></div></div></nav>
<main class="container py-4 py-lg-5"><?php show_flash(); ?>
<?php }
function page_end(): void { ?>
</main><footer class="footer py-4 mt-5"><div class="container d-flex flex-column flex-md-row justify-content-between gap-2"><span class="fw-semibold">fannystore<span class="text-primary">.</span></span><span class="text-secondary small">Pilihan baik, untuk hari yang lebih baik.</span><span class="text-secondary small">&copy; <?= date('Y') ?> Fannystore Store</span></div></footer><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
<?php }
