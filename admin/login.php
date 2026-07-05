<?php
session_start();
require_once __DIR__ . '/../includes/functions.php';

// Auto-buat akun admin default jika tabel admin_users masih kosong.
// Ini memastikan hash password dibuat oleh PHP versi server Anda sendiri.
$count = (int)$pdo->query("SELECT COUNT(*) c FROM admin_users")->fetch()['c'];
if ($count === 0) {
    $defaultHash = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO admin_users (username, password) VALUES ('admin', :p)")->execute(['p' => $defaultHash]);
}

if (!empty($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = :u LIMIT 1");
    $stmt->execute(['u' => $username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['last_regen'] = time();
        header('Location: dashboard.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login — Undangan Pernikahan</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Jost:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/admin.css">
</head>
<body class="login-body">
  <div class="login-box">
    <div class="login-brand">
      <div class="login-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M12 2l2.4 4.9L20 8l-4 3.9L17 18l-5-2.6L7 18l1-6.1L4 8l5.6-1.1L12 2z"/></svg>
      </div>
      <h1>Panel Admin</h1>
      <p>Undangan Pernikahan</p>
    </div>
    <?php if ($error): ?>
      <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="post">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" required autofocus autocomplete="username">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required autocomplete="current-password">
      <button type="submit">Masuk</button>
    </form>
    <p class="login-hint">Akun default: <code>admin</code> / <code>admin123</code> — segera ganti setelah login pertama.</p>
    <p class="login-back"><a href="../index.php">&larr; Kembali ke undangan</a></p>
  </div>
</body>
</html>
