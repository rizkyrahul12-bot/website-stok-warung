<?php
require_once __DIR__ . '/koneksi.php';

$user = require_login('penjual');
$message = $_GET['message'] ?? '';
$error = $_GET['error'] ?? '';
$pageTitle = 'Dashboard Penjual';

$stmt = $koneksi->prepare('SELECT id, nama_barang, kategori, stok, created_at FROM barang WHERE user_id = ? ORDER BY id DESC');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$result = $stmt->get_result();

require_once __DIR__ . '/header.php';
?>

<div class="dashboard-header">
    <div>
        <h2>Dashboard Penjual</h2>
        <p class="muted"><?= e($user['nama_warung'] ?: 'Nama warung belum diisi'); ?>, <?= e($user['alamat_warung'] ?: 'Alamat warung belum diisi'); ?></p>
    </div>
</div>

<?php if ($message): ?>
    <div class="alert success"><?= e($message); ?></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert error"><?= e($error); ?></div>
<?php endif; ?>

<div class="grid two">
    <div class="card">
        <h3>Tambah Barang</h3>
        <form action="/proses.php" method="post">
            <input type="hidden" name="action" value="tambah_barang">

            <label for="nama_barang">Nama Barang</label>
            <input type="text" id="nama_barang" name="nama_barang" required>

            <label for="kategori">Kategori</label>
            <select id="kategori" name="kategori" required>
                <option value="Makanan">Makanan</option>
                <option value="Minuman">Minuman</option>
                <option value="Sembako">Sembako</option>
                <option value="Kebersihan">Kebersihan</option>
                <option value="Lainnya">Lainnya</option>
            </select>

            <label for="stok">Stok</label>
            <input type="number" id="stok" name="stok" min="0" required>

            <button type="submit" class="btn full">Simpan Barang</button>
        </form>
    </div>

    <div class="card">
        <h3>Update Data Warung</h3>
        <form action="/proses.php" method="post">
            <input type="hidden" name="action" value="update_warung">

            <label for="nama_warung">Nama Warung</label>
            <input type="text" id="nama_warung" name="nama_warung" value="<?= e($user['nama_warung']); ?>" required>

            <label for="alamat_warung">Alamat Warung</label>
            <input type="text" id="alamat_warung" name="alamat_warung" value="<?= e($user['alamat_warung']); ?>" required>

            <button type="submit" class="btn full">Update Warung</button>
        </form>
    </div>
</div>

<h2>Daftar Stok Barang</h2>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Tanggal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php $no = 1; while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= e($row['nama_barang']); ?></td>
                        <td><?= e($row['kategori']); ?></td>
                        <td>
                            <form class="inline-form" action="/proses.php" method="post">
                                <input type="hidden" name="action" value="update_stok">
                                <input type="hidden" name="id" value="<?= (int) $row['id']; ?>">
                                <input type="number" name="stok" value="<?= (int) $row['stok']; ?>" min="0" required>
                                <button type="submit" class="btn small">Update</button>
                            </form>
                        </td>
                        <td><?= e($row['created_at']); ?></td>
                        <td>
                            <form action="/proses.php" method="post" onsubmit="return confirm('Hapus barang ini?');">
                                <input type="hidden" name="action" value="hapus_barang">
                                <input type="hidden" name="id" value="<?= (int) $row['id']; ?>">
                                <button type="submit" class="btn danger small">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="center muted">Belum ada barang.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>
