<?php
require_once __DIR__ . '/koneksi.php';

if (current_user()) {
    redirect_to('index.php');
}

$error = $_GET['error'] ?? '';
$pageTitle = 'Register';
require_once __DIR__ . '/header.php';
?>

<div class="card form-card">
    <h2>Daftar Akun</h2>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error); ?></div>
    <?php endif; ?>

    <form action="/proses.php" method="post">
        <input type="hidden" name="action" value="register">

        <label for="role">Daftar Sebagai</label>
        <select id="role" name="role" required>
            <option value="penjual">Penjual</option>
            <option value="pembeli">Pembeli</option>
        </select>

        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" required>

        <label for="nama_warung">Nama Warung</label>
        <input type="text" id="nama_warung" name="nama_warung" placeholder="Wajib untuk penjual">

        <label for="alamat_warung">Alamat Warung</label>
        <input type="text" id="alamat_warung" name="alamat_warung" placeholder="Wajib untuk penjual">

        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" minlength="6" required>

        <button type="submit" class="btn full">Daftar</button>
    </form>

    <p class="muted center">Sudah punya akun? <a href="/login.php">Login</a></p>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
