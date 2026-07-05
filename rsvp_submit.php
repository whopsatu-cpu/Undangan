<?php
require_once __DIR__ . '/includes/functions.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Metode tidak diizinkan.']);
    exit;
}

$name = trim($_POST['name'] ?? '');
$attendance = $_POST['attendance'] ?? 'Hadir';
$guestCount = max(1, min(10, (int)($_POST['guest_count'] ?? 1)));
$message = trim($_POST['message'] ?? '');

if ($name === '') {
    echo json_encode(['success' => false, 'message' => 'Nama wajib diisi.']);
    exit;
}
if (!in_array($attendance, ['Hadir', 'Tidak Hadir', 'Ragu-ragu'], true)) {
    $attendance = 'Hadir';
}

try {
    $stmt = $pdo->prepare("INSERT INTO rsvp (name, attendance, guest_count, message) VALUES (:n, :a, :g, :m)");
    $stmt->execute([
        'n' => safe_substr($name, 150),
        'a' => $attendance,
        'g' => $guestCount,
        'm' => safe_substr($message, 500),
    ]);

    $wishHtml = '';
    if ($message !== '') {
        $wishHtml = '<div class="wish-item"><span class="wname">' . htmlspecialchars($name) .
            '</span><span class="wtag">' . htmlspecialchars($attendance) . '</span>' .
            '<div class="wmsg">' . nl2br(htmlspecialchars($message)) . '</div></div>';
    }

    echo json_encode([
        'success' => true,
        'message' => 'Terima kasih! Konfirmasi Anda telah kami terima.',
        'wish_html' => $wishHtml,
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data. Silakan coba lagi.']);
}
