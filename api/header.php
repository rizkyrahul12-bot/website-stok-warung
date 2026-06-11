<?php
$userAktif = current_user();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Website Stok Warung'); ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <div class="container">
        <nav class="nav">
            <a class="brand" href="/index.php">Stok Warung</a>
            <div class="nav-links">
                <?php if ($userAktif): ?>
                    <?php if ($userAktif['role'] === 'penjual'): ?>
                        <a href="/admin.php">Dashboard</a>
                    <?php else: ?>
                        <a href="/pembeli.php">Cari Barang</a>
                    <?php endif; ?>
                    <a href="/proses.php?action=logout">Logout</a>
                <?php else: ?>
                    <a href="/login.php">Login</a>
                    <a href="/register.php">Register</a>
                <?php endif; ?>
            </div>
        </nav>
