<?php
require_once __DIR__ . '/koneksi.php';

$user = require_login('pembeli');
$q = trim($_GET['q'] ?? '');
$pageTitle = 'Cari Barang';

if ($q !== '') {
    $keyword = '%' . $q . '%';
    $stmt = $koneksi->prepare('SELECT b.nama_barang, b.kategori, b.stok, u.nama_warung, u.alamat_warung FROM barang b JOIN users u ON b.user_id = u.id WHERE b.nama_barang LIKE ? OR b.kategori LIKE ? OR u.nama_warung LIKE ? ORDER BY b.id DESC');
    $stmt->bind_param('sss', $keyword, $keyword, $keyword);
} else {
    $stmt = $koneksi->prepare('SELECT b.nama_barang, b.kategori, b.stok, u.nama_warung, u.alamat_warung FROM barang b JOIN users u ON b.user_id = u.id ORDER BY b.id DESC');
}

$stmt->execute();
$result = $stmt->get_result();

require_once __DIR__ . '/header.php';
?>

<div class="dashboard-header">
    <div>
        <h2>Daftar Stok Barang</h2>
        <p class="muted">Cari barang berdasarkan nama barang, kategori, atau nama warung.</p>
    </div>
</div>

<form class="search-form" action="/pembeli.php" method="get">
    <input type="text" name="q" value="<?= e($q); ?>" placeholder="Contoh: beras, minuman, Warung Bu Siti">
    <button type="submit" class="btn">Cari</button>
    <a class="btn btn-secondary" href="/pembeli.php">Reset</a>
</form>

<div class="hasil">
    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card stok-card">
                <h3><?= e($row['nama_barang']); ?></h3>
                <p><strong>Kategori:</strong> <?= e($row['kategori']); ?></p>
                <p><strong>Stok:</strong> <?= (int) $row['stok']; ?></p>
                <p><strong>Warung:</strong> <?= e($row['nama_warung'] ?: 'Nama warung belum diisi'); ?></p>
                <p><strong>Alamat:</strong> <?= e($row['alamat_warung'] ?: 'Alamat warung belum diisi'); ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="card center muted">Barang tidak ditemukan.</div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
