<?php
require_once __DIR__ . '/includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    header('Location: dashboard.php?error=' . urlencode('Sesi tidak valid, silakan coba lagi.'));
    exit;
}

$allowedText = [
    'groom_name', 'groom_nickname', 'groom_parents',
    'bride_name', 'bride_nickname', 'bride_parents',
    'hero_greeting', 'opening_quote', 'opening_quote_source', 'love_story',
    'akad_date', 'akad_time', 'akad_venue', 'akad_address',
    'resepsi_date', 'resepsi_time', 'resepsi_venue', 'resepsi_address', 'maps_link',
    'gift_bank_name', 'gift_account_number', 'gift_account_name', 'gift_address',
    'closing_message', 'footer_text',
    'theme_primary_color', 'theme_gold_color', 'theme_bg_color',
];

// theme_layout divalidasi ketat (whitelist) karena nilainya dipakai
// langsung sebagai nama class CSS di <body> pada index.php.
$allowedThemeLayouts = ['modern', 'jawa', 'sunda', 'bali', 'minang'];
if (array_key_exists('theme_layout', $_POST) && in_array($_POST['theme_layout'], $allowedThemeLayouts, true)) {
    set_setting($pdo, 'theme_layout', $_POST['theme_layout']);
}

$fileFields = [
    'groom_photo'      => ['folder' => 'photos', 'ext' => ['jpg', 'jpeg', 'png', 'webp']],
    'bride_photo'      => ['folder' => 'photos', 'ext' => ['jpg', 'jpeg', 'png', 'webp']],
    'cover_photo'      => ['folder' => 'photos', 'ext' => ['jpg', 'jpeg', 'png', 'webp']],
    'gift_barcode'     => ['folder' => 'gift', 'ext' => ['jpg', 'jpeg', 'png', 'webp']],
    'background_music' => ['folder' => 'music', 'ext' => ['mp3', 'ogg', 'wav']],
];

$settings = get_all_settings($pdo);
$errors = [];

// Proses teks
foreach ($allowedText as $key) {
    if (array_key_exists($key, $_POST)) {
        set_setting($pdo, $key, trim($_POST[$key]));
    }
}

// Proses file & musik
// Di dalam foreach ($fileFields), pastikan untuk 'background_music' hanya memproses upload
foreach ($fileFields as $key => $conf) {
    // 1. Hapus jika checkbox dicentang
    if (!empty($_POST['remove_' . $key])) {
        delete_old_file($settings[$key] ?? null);
        set_setting($pdo, $key, '');
        continue;
    }

    // 2. Upload file biasa
    try {
        $path = handle_upload($key, $conf['folder'], $conf['ext'], 25); // Maksimal 25MB
        if ($path) {
            delete_old_file($settings[$key] ?? null);
            set_setting($pdo, $key, $path);
        }
    } catch (RuntimeException $e) {
        if ($_FILES[$key]['error'] !== UPLOAD_ERR_NO_FILE) {
            $errors[] = $key . ': ' . $e->getMessage();
        }
    }
}

$section = $_POST['section'] ?? 'content';
if ($errors) {
    header('Location: dashboard.php?section=' . urlencode($section) . '&error=' . urlencode(implode(' | ', $errors)));
} else {
    header('Location: dashboard.php?section=' . urlencode($section) . '&saved=1');
}
exit;