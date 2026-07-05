<?php
/**
 * Konfigurasi koneksi database (XAMPP default: MySQL di localhost, user root, tanpa password)
 * Ubah nilai di bawah ini jika konfigurasi MySQL Anda berbeda.
 */
define('DB_HOST', 'localhost');
define('DB_NAME', 'wedding_invitation');
define('DB_USER', 'root');
define('DB_PASS', '');

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    die('
    <div style="font-family: sans-serif; max-width:600px; margin:60px auto; padding:24px; border:1px solid #e2b8b8; background:#fff5f5; border-radius:8px;">
        <h2 style="color:#b02a2a;">Koneksi database gagal</h2>
        <p>Pastikan:</p>
        <ol>
            <li>XAMPP (Apache &amp; MySQL) sudah dijalankan.</li>
            <li>Database <code>wedding_invitation</code> sudah dibuat dengan mengimpor file <code>database.sql</code> melalui phpMyAdmin.</li>
            <li>Konfigurasi di <code>config/database.php</code> sudah sesuai.</li>
        </ol>
        <p style="color:#888;font-size:13px;">Detail error: ' . htmlspecialchars($e->getMessage()) . '</p>
    </div>');
}
