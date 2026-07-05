<?php
require_once __DIR__ . '/includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    header('Location: dashboard.php?section=rsvp&error=' . urlencode('Sesi tidak valid.'));
    exit;
}

$id = (int)($_POST['id'] ?? 0);
$pdo->prepare("DELETE FROM rsvp WHERE id = :id")->execute(['id' => $id]);

header('Location: dashboard.php?section=rsvp&saved=1');
exit;
