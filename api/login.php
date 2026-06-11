<?php
require_once __DIR__ . '/koneksi.php';

if (current_user()) {
    redirect_to('index.php');
}

$error = $_GET['error'] ?? '';
$pageTitle = 'Login';
require_once __DIR__ . '/header.php';
?>

<div class="card form-card">
    <h2>Login</h2>

    <?php if ($error): ?>
        <div class="alert error"><?= e($error); ?></div>
    <?php endif; ?>

    <form action="/proses.php" method="post">
        <input type="hidden" name="action" value="login">

        <label for="username">Username</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="btn full">Login</button>
    </form>

    <p class="muted center">Belum punya akun? <a href="/register.php">Daftar di sini</a></p>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
