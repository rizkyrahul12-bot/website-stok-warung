<?php
require_once __DIR__ . '/koneksi.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    if ($action === 'logout') {
        logout_user();
        redirect_to('login.php');
    }

    if ($action === 'login') {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            redirect_to('login.php?error=' . urlencode('Username dan password wajib diisi.'));
        }

        $stmt = $koneksi->prepare('SELECT id, username, password, role, nama_warung, alamat_warung, nama_lengkap FROM users WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if (!$user || !password_verify($password, $user['password'])) {
            redirect_to('login.php?error=' . urlencode('Username atau password salah.'));
        }

        set_login_cookie($user);
        redirect_to($user['role'] === 'penjual' ? 'admin.php' : 'pembeli.php');
    }

    if ($action === 'register') {
        $role = $_POST['role'] ?? 'penjual';
        $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
        $namaWarung = trim($_POST['nama_warung'] ?? '');
        $alamatWarung = trim($_POST['alamat_warung'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!in_array($role, ['penjual', 'pembeli'], true)) {
            $role = 'penjual';
        }

        if ($namaLengkap === '' || $username === '' || strlen($password) < 6) {
            redirect_to('register.php?error=' . urlencode('Data belum lengkap. Password minimal 6 karakter.'));
        }

        if ($role === 'penjual' && ($namaWarung === '' || $alamatWarung === '')) {
            redirect_to('register.php?error=' . urlencode('Nama warung dan alamat wajib diisi untuk penjual.'));
        }

        if ($role === 'pembeli') {
            $namaWarung = null;
            $alamatWarung = $alamatWarung ?: 'Alamat warung belum diisi';
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $koneksi->prepare('INSERT INTO users (nama_warung, alamat_warung, username, password, role, nama_lengkap) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('ssssss', $namaWarung, $alamatWarung, $username, $hash, $role, $namaLengkap);
        $stmt->execute();

        redirect_to('login.php?error=' . urlencode('Registrasi berhasil. Silakan login.'));
    }

    if ($action === 'tambah_barang') {
        $user = require_login('penjual');
        $namaBarang = trim($_POST['nama_barang'] ?? '');
        $kategori = trim($_POST['kategori'] ?? 'Lainnya');
        $stok = (int) ($_POST['stok'] ?? 0);

        if ($namaBarang === '' || $stok < 0) {
            redirect_to('admin.php?error=' . urlencode('Data barang tidak valid.'));
        }

        $namaWarung = $user['nama_warung'] ?: 'Nama warung belum diisi';
        $alamatWarung = $user['alamat_warung'] ?: 'Alamat warung belum diisi';

        $stmt = $koneksi->prepare('INSERT INTO barang (user_id, nama_warung, alamat, nama_barang, kategori, stok) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->bind_param('issssi', $user['id'], $namaWarung, $alamatWarung, $namaBarang, $kategori, $stok);
        $stmt->execute();

        redirect_to('admin.php?message=' . urlencode('Barang berhasil ditambahkan.'));
    }

    if ($action === 'update_stok') {
        $user = require_login('penjual');
        $id = (int) ($_POST['id'] ?? 0);
        $stok = (int) ($_POST['stok'] ?? 0);

        if ($id <= 0 || $stok < 0) {
            redirect_to('admin.php?error=' . urlencode('Data stok tidak valid.'));
        }

        $stmt = $koneksi->prepare('UPDATE barang SET stok = ? WHERE id = ? AND user_id = ?');
        $stmt->bind_param('iii', $stok, $id, $user['id']);
        $stmt->execute();

        redirect_to('admin.php?message=' . urlencode('Stok berhasil diupdate.'));
    }

    if ($action === 'hapus_barang') {
        $user = require_login('penjual');
        $id = (int) ($_POST['id'] ?? 0);

        if ($id <= 0) {
            redirect_to('admin.php?error=' . urlencode('Data barang tidak valid.'));
        }

        $stmt = $koneksi->prepare('DELETE FROM barang WHERE id = ? AND user_id = ?');
        $stmt->bind_param('ii', $id, $user['id']);
        $stmt->execute();

        redirect_to('admin.php?message=' . urlencode('Barang berhasil dihapus.'));
    }

    if ($action === 'update_warung') {
        $user = require_login('penjual');
        $namaWarung = trim($_POST['nama_warung'] ?? '');
        $alamatWarung = trim($_POST['alamat_warung'] ?? '');

        if ($namaWarung === '' || $alamatWarung === '') {
            redirect_to('admin.php?error=' . urlencode('Nama dan alamat warung wajib diisi.'));
        }

        $stmt = $koneksi->prepare('UPDATE users SET nama_warung = ?, alamat_warung = ? WHERE id = ?');
        $stmt->bind_param('ssi', $namaWarung, $alamatWarung, $user['id']);
        $stmt->execute();

        $stmt = $koneksi->prepare('UPDATE barang SET nama_warung = ?, alamat = ? WHERE user_id = ?');
        $stmt->bind_param('ssi', $namaWarung, $alamatWarung, $user['id']);
        $stmt->execute();

        $stmt = $koneksi->prepare('SELECT id, username, role, nama_warung, alamat_warung, nama_lengkap FROM users WHERE id = ? LIMIT 1');
        $stmt->bind_param('i', $user['id']);
        $stmt->execute();
        $updatedUser = $stmt->get_result()->fetch_assoc();
        set_login_cookie($updatedUser);

        redirect_to('admin.php?message=' . urlencode('Data warung berhasil diupdate.'));
    }

    redirect_to('index.php');
} catch (mysqli_sql_exception $e) {
    if ((int) $e->getCode() === 1062) {
        redirect_to('register.php?error=' . urlencode('Username sudah digunakan.'));
    }

    http_response_code(500);
    echo 'Terjadi kesalahan proses. Periksa koneksi database dan struktur tabel.';
}
