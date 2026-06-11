<?php
// Konfigurasi koneksi database untuk Vercel.
// Isi lewat Environment Variables di dashboard Vercel.

function env_value($key, $default = '') {
    $value = getenv($key);
    return $value !== false ? $value : $default;
}

function parse_mysql_url($url) {
    $parts = parse_url($url);
    if ($parts === false) {
        return null;
    }

    return [
        'host' => $parts['host'] ?? '',
        'port' => isset($parts['port']) ? (int) $parts['port'] : 3306,
        'user' => isset($parts['user']) ? urldecode($parts['user']) : '',
        'pass' => isset($parts['pass']) ? urldecode($parts['pass']) : '',
        'name' => isset($parts['path']) ? ltrim($parts['path'], '/') : ''
    ];
}

$mysqlUrl = env_value('MYSQL_URL', env_value('MYSQL_PUBLIC_URL', ''));
$dbConfig = $mysqlUrl ? parse_mysql_url($mysqlUrl) : null;

$dbHost = $dbConfig['host'] ?? env_value('DB_HOST', '127.0.0.1');
$dbPort = $dbConfig['port'] ?? (int) env_value('DB_PORT', '3306');
$dbUser = $dbConfig['user'] ?? env_value('DB_USER', 'root');
$dbPass = $dbConfig['pass'] ?? env_value('DB_PASS', '');
$dbName = $dbConfig['name'] ?? env_value('DB_NAME', 'db_stok_warung');

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $koneksi = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
    $koneksi->set_charset('utf8mb4');
} catch (Throwable $e) {
    http_response_code(500);
    die('Koneksi database gagal. Periksa Environment Variables di Vercel.');
}

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function base_url($path = '') {
    return '/' . ltrim($path, '/');
}

function is_https_request() {
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }

    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') {
        return true;
    }

    return false;
}

function cookie_options($expires) {
    return [
        'expires' => $expires,
        'path' => '/',
        'secure' => is_https_request(),
        'httponly' => true,
        'samesite' => 'Lax'
    ];
}

function auth_secret() {
    return env_value('AUTH_SECRET', 'ganti_dengan_random_secret_panjang');
}

function base64url_encode_custom($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decode_custom($data) {
    $remainder = strlen($data) % 4;
    if ($remainder) {
        $data .= str_repeat('=', 4 - $remainder);
    }
    return base64_decode(strtr($data, '-_', '+/'));
}

function sign_payload($payload) {
    return hash_hmac('sha256', $payload, auth_secret());
}

function set_login_cookie($user) {
    $payload = [
        'id' => (int) $user['id'],
        'username' => $user['username'],
        'role' => $user['role'],
        'nama_warung' => $user['nama_warung'] ?? '',
        'alamat_warung' => $user['alamat_warung'] ?? '',
        'nama_lengkap' => $user['nama_lengkap'] ?? '',
        'exp' => time() + (60 * 60 * 24)
    ];

    $encodedPayload = base64url_encode_custom(json_encode($payload));
    $signature = sign_payload($encodedPayload);
    setcookie('stok_user', $encodedPayload . '.' . $signature, cookie_options($payload['exp']));
}

function current_user() {
    if (empty($_COOKIE['stok_user'])) {
        return null;
    }

    $parts = explode('.', $_COOKIE['stok_user'], 2);
    if (count($parts) !== 2) {
        return null;
    }

    [$encodedPayload, $signature] = $parts;
    $expectedSignature = sign_payload($encodedPayload);

    if (!hash_equals($expectedSignature, $signature)) {
        return null;
    }

    $payload = json_decode(base64url_decode_custom($encodedPayload), true);
    if (!is_array($payload) || empty($payload['exp']) || $payload['exp'] < time()) {
        return null;
    }

    return $payload;
}

function logout_user() {
    setcookie('stok_user', '', cookie_options(time() - 3600));
}

function require_login($role = null) {
    $user = current_user();
    if (!$user) {
        header('Location: ' . base_url('login.php'));
        exit;
    }

    if ($role !== null && $user['role'] !== $role) {
        header('Location: ' . base_url('index.php'));
        exit;
    }

    return $user;
}

function redirect_to($path) {
    header('Location: ' . base_url($path));
    exit;
}
