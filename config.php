<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 1. Konfigurasi Database (Otomatis baca Environment Variables Vercel, fallback ke localhost)
$host = getenv('DB_HOST') ?: 'localhost';
$port = getenv('DB_PORT') ?: '3306';
$db   = getenv('DB_NAME') ?: 'erdi_portfolio';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

$pdoOptions = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

// Wajib aktif jika memakai TiDB Cloud / Aiven MySQL (DB_SSL=true)
if (getenv('DB_SSL') === 'true') {
    $pdoOptions[PDO::MYSQL_ATTR_SSL_CA] = '/etc/ssl/certs/ca-certificates.crt';
    $pdoOptions[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
}

try {
    $pdo = new PDO(
        "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        $pdoOptions
    );
} catch (PDOException $e) {
    http_response_code(500);
    die('Koneksi database gagal: ' . htmlspecialchars($e->getMessage()));
}

// 2. Helper Keamanan & Sanitasi
function e($str): string {
    return htmlspecialchars((string)($str ?? ''), ENT_QUOTES, 'UTF-8');
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        die('Invalid CSRF token.');
    }
}

// 3. Helper Upload Gambar (Mendukung Vercel Read-Only Filesystem + Localhost)
function handle_upload(string $fieldName, string $prefix = 'img', ?string $oldPath = null): ?string {
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return $oldPath;
    }

    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return $oldPath;
    }

    $tmpPath = $_FILES[$fieldName]['tmp_name'];
    $finfo   = new finfo(FILEINFO_MIME_TYPE);
    $mime    = $finfo->file($tmpPath);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    if (!isset($allowed[$mime])) {
        return $oldPath;
    }

    $ext = $allowed[$mime];

    // Mode Vercel (Serverless read-only): simpan sebagai Data URI Base64 agar langsung tampil dari DB
    if (getenv('VERCEL') === '1' || getenv('VERCEL_ENV')) {
        if (filesize($tmpPath) > 900 * 1024) {
            return $oldPath; // Batas aman < 900 KB untuk kolom database
        }
        $data = base64_encode(file_get_contents($tmpPath));
        return "data:{$mime};base64,{$data}";
    }

    // Mode Localhost (XAMPP / Laragon): simpan ke folder assets/uploads/
    $uploadDir = __DIR__ . '/assets/uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = $prefix . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    if (move_uploaded_file($tmpPath, $uploadDir . $filename)) {
        return 'assets/uploads/' . $filename;
    }

    return $oldPath;
}