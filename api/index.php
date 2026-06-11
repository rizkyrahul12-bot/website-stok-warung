<?php
require_once __DIR__ . '/koneksi.php';

$user = current_user();
if ($user) {
    if ($user['role'] === 'penjual') {
        redirect_to('admin.php');
    }
    redirect_to('pembeli.php');
}

$pageTitle = 'Website Stok Warung';
require_once __DIR__ . '/header.php';
?>

<section class="hero">
    <h1>Website Stok Warung</h1>
    <p>Kelola stok barang warung dengan tampilan sederhana dan data yang tersimpan di database MySQL online.</p>
    <div class="button-group">
        <a class="btn" href="/login.php">Login</a>
        <a class="btn btn-secondary" href="/register.php">Daftar Akun</a>
    </div>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
