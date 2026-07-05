<?php
require_once __DIR__ . '/includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    header('Location: dashboard.php?section=account&error=' . urlencode('Sesi tidak valid.'));
    exit;
}

$currentPassword = $_POST['current_password'] ?? '';
$newUsername = trim($_POST['new_username'] ?? '');
$newPassword = $_POST['new_password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

$stmt = $pdo->prepare("SELECT * FROM admin_users WHERE id = :id");
$stmt->execute(['id' => $_SESSION['admin_id']]);
$admin = $stmt->fetch();

if (!$admin || !password_verify($currentPassword, $admin['password'])) {
    header('Location: dashboard.php?section=account&error=' . urlencode('Password saat ini salah.'));
    exit;
}

if ($newUsername === '') {
    header('Location: dashboard.php?section=account&error=' . urlencode('Username tidak boleh kosong.'));
    exit;
}

if ($newPassword !== '' && $newPassword !== $confirmPassword) {
    header('Location: dashboard.php?section=account&error=' . urlencode('Konfirmasi password baru tidak cocok.'));
    exit;
}

if ($newPassword !== '' && strlen($newPassword) < 6) {
    header('Location: dashboard.php?section=account&error=' . urlencode('Password baru minimal 6 karakter.'));
    exit;
}

if ($newPassword !== '') {
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $pdo->prepare("UPDATE admin_users SET username = :u, password = :p WHERE id = :id")
        ->execute(['u' => $newUsername, 'p' => $hash, 'id' => $admin['id']]);
} else {
    $pdo->prepare("UPDATE admin_users SET username = :u WHERE id = :id")
        ->execute(['u' => $newUsername, 'id' => $admin['id']]);
}

$_SESSION['admin_username'] = $newUsername;
header('Location: dashboard.php?section=account&saved=1');
exit;
