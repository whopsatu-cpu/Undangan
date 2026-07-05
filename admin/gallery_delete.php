<?php
require_once __DIR__ . '/includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    header('Location: dashboard.php?section=gallery&error=' . urlencode('Sesi tidak valid.'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM gallery WHERE id = :id");
$stmt->execute(['id' => $id]);
$item = $stmt->fetch();

if ($item) {
    delete_old_file($item['image_path']);
    $pdo->prepare("DELETE FROM gallery WHERE id = :id")->execute(['id' => $id]);
}

header('Location: dashboard.php?section=gallery&saved=1');
exit;
