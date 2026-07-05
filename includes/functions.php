<?php
require_once __DIR__ . '/../config/database.php';

/**
 * Ambil semua settings sebagai associative array (key => value).
 */
function get_all_settings(PDO $pdo): array
{
    static $cache = null;
    if ($cache !== null) return $cache;

    $cache = [];
    $stmt = $pdo->query("SELECT setting_key, setting_value FROM settings");
    foreach ($stmt->fetchAll() as $row) {
        $cache[$row['setting_key']] = $row['setting_value'];
    }
    return $cache;
}

/**
 * Ambil satu setting, dengan fallback default.
 */
function s(array $settings, string $key, string $default = ''): string
{
    return isset($settings[$key]) && $settings[$key] !== '' ? $settings[$key] : $default;
}

/**
 * Update / insert satu setting.
 */
function set_setting(PDO $pdo, string $key, string $value): void
{
    $stmt = $pdo->prepare(
        "INSERT INTO settings (setting_key, setting_value) VALUES (:k, :v)
         ON DUPLICATE KEY UPDATE setting_value = :v2"
    );
    $stmt->execute(['k' => $key, 'v' => $value, 'v2' => $value]);
}

/**
 * Render path gambar untuk ditampilkan di <img src="">.
 * Path disimpan relatif terhadap root project, misalnya "uploads/photos/abc.jpg".
 */
function img_url(string $path): string
{
    if (empty($path)) return '';
    // Jika path sudah berupa URL absolut (http/https), pakai apa adanya
    if (preg_match('#^https?://#i', $path)) return $path;
    return base_url($path);
}

/**
 * Base URL relatif otomatis mengikuti folder tempat project di-hosting di htdocs.
 */
function base_url(string $path = ''): string
{
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    // Jika diakses dari folder admin, naik satu level
    if (basename($scriptDir) === 'admin') {
        $scriptDir = dirname($scriptDir);
    }
    $scriptDir = rtrim($scriptDir, '/');
    return $scriptDir . '/' . ltrim($path, '/');
}

/**
 * Upload file dengan validasi tipe & ukuran. Mengembalikan path relatif tersimpan atau null jika gagal/tidak ada file.
 */
function handle_upload(string $fieldName, string $subfolder, array $allowedExt, int $maxSizeMB = 15): ?string
{
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Terjadi kesalahan saat mengunggah file.');
    }
    if ($file['size'] > $maxSizeMB * 1024 * 1024) {
        throw new RuntimeException("Ukuran file maksimal {$maxSizeMB}MB.");
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        throw new RuntimeException('Format file tidak didukung (' . implode(', ', $allowedExt) . ').');
    }
    $destDir = __DIR__ . '/../uploads/' . trim($subfolder, '/');
    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }
    $filename = bin2hex(random_bytes(8)) . '.' . $ext;
    $destPath = $destDir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        throw new RuntimeException('Gagal menyimpan file ke server.');
    }
    return 'uploads/' . trim($subfolder, '/') . '/' . $filename;
}

/**
 * Hapus file lama (dipakai saat mengganti foto/musik) jika ada.
 */
function delete_old_file(?string $relativePath): void
{
    if (empty($relativePath)) return;
    $full = __DIR__ . '/../' . $relativePath;
    if (is_file($full)) {
        @unlink($full);
    }
}

/**
 * Potong string dengan aman meski ekstensi mbstring tidak aktif di server.
 */
function safe_substr(string $text, int $length): string
{
    return function_exists('mb_substr') ? mb_substr($text, 0, $length) : substr($text, 0, $length);
}

function format_tanggal_indonesia(string $date): string
{
    $bulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $ts = strtotime($date);
    if (!$ts) return $date;
    return date('d', $ts) . ' ' . $bulan[(int)date('n', $ts)] . ' ' . date('Y', $ts);
}
