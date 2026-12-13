<?php
require_once '../config.php';
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $attempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'started' => time()];
  if (time() - $attempts['started'] > 900) $attempts = ['count' => 0, 'started' => time()];
  if ($attempts['count'] >= 5) { $err = 'Terlalu banyak percobaan. Coba lagi dalam beberapa menit.'; }
  if ($err) { }
  else {
  $st = $pdo->prepare("SELECT * FROM admins WHERE username=?");
  $st->execute([$_POST['username'] ?? '']);
  $a = $st->fetch();
  if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $a['id'];
    $_SESSION['admin_user'] = $a['username'];
    header('Location: index.php');
    exit;
  }
  if (!$a || !password_verify($_POST['password'] ?? '', $a['password'])) {
    $attempts['count']++;
    $_SESSION['login_attempts'] = $attempts;
    $err = 'Username atau password salah.';
  }
  }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin Login — Erdi Portfolio</title>
<link rel="icon" href="../assets/img/logo pertofolio Erdi.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="login-wrap">
  <div class="login-blob"></div>
  <div class="login">
    <div class="brand"><img src="../assets/img/logo pertofolio Erdi.png" alt="Logo Erdi"><span>ERDI / ADMIN</span></div>
    <h1>Portfolio Admin</h1>
    <?php if ($err): ?><div class="error"><?= e($err) ?></div><?php endif; ?>
    <form method="post">
      <?= csrf_field() ?>
      <div class="field"><label>Username</label><input name="username" required></div>
      <div class="field" style="margin-top:14px;"><label>Password</label><input type="password" name="password" required></div>
      <div class="btn-row"><button type="submit" style="width:100%;justify-content:center;">Masuk</button></div>
    </form>
    <p class="hint">Default: <b>admin</b> / <b>admin123</b> — segera ganti lewat menu Pengaturan setelah masuk.</p>
  </div>
</div>
</body>
</html>
