<?php
require_once __DIR__ . '/includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_verify()) {
    header('Location: dashboard.php?section=gallery&error=' . urlencode('Sesi tidak valid.'));
    exit;
}

$errors = [];
$uploaded = 0;

if (!empty($_FILES['gallery_photos']['name'][0])) {
    $count = count($_FILES['gallery_photos']['name']);
    $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
    $maxOrder = (int)$pdo->query("SELECT COALESCE(MAX(sort_order),0) m FROM gallery")->fetch()['m'];

    for ($i = 0; $i < $count; $i++) {
        if ($_FILES['gallery_photos']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
        $tmpFile = [
            'name' => $_FILES['gallery_photos']['name'][$i],
            'type' => $_FILES['gallery_photos']['type'][$i],
            'tmp_name' => $_FILES['gallery_photos']['tmp_name'][$i],
            'error' => $_FILES['gallery_photos']['error'][$i],
            'size' => $_FILES['gallery_photos']['size'][$i],
        ];
        $_FILES['__single'] = $tmpFile;
        try {
            $path = handle_upload('__single', 'gallery', $allowedExt, 15);
            if ($path) {
                $maxOrder++;
                $stmt = $pdo->prepare("INSERT INTO gallery (image_path, caption, sort_order) VALUES (:p, '', :o)");
                $stmt->execute(['p' => $path, 'o' => $maxOrder]);
                $uploaded++;
            }
        } catch (RuntimeException $e) {
            $errors[] = $_FILES['gallery_photos']['name'][$i] . ': ' . $e->getMessage();
        }
    }
}

if ($errors) {
    header('Location: dashboard.php?section=gallery&error=' . urlencode(implode(' | ', $errors)));
} else {
    header('Location: dashboard.php?section=gallery&saved=1');
}
exit;
