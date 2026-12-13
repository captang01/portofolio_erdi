<?php
require_once '../config.php';

/*
 * Hanya admin yang sudah login yang boleh mengakses halaman ini.
 */
if (empty($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$err = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    // Validasi username
    if ($username === '') {
        $err = 'Username wajib diisi.';
    } elseif (!preg_match('/^[A-Za-z0-9_.-]{3,50}$/', $username)) {
        $err = 'Username hanya boleh berisi huruf, angka, titik, underscore, dan tanda minus (3–50 karakter).';
    }

    // Validasi password
    elseif ($password === '') {
        $err = 'Password wajib diisi.';
    } elseif (strlen($password) < 8) {
        $err = 'Password minimal 8 karakter.';
    } elseif ($password !== $password_confirm) {
        $err = 'Konfirmasi password tidak cocok.';
    }

    if (!$err) {
        try {
            // Cek apakah username sudah digunakan
            $check = $pdo->prepare(
                "SELECT id FROM admins WHERE username = ? LIMIT 1"
            );
            $check->execute([$username]);

            if ($check->fetch()) {
                $err = 'Username tersebut sudah digunakan.';
            } else {
                // Hash password otomatis
                $hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare(
                    "INSERT INTO admins (username, password) VALUES (?, ?)"
                );
                $stmt->execute([$username, $hash]);

                $success = 'Admin "' . e($username) . '" berhasil ditambahkan.';
            }
        } catch (PDOException $e) {
            $err = 'Gagal menambahkan admin. Silakan coba lagi.';
        }
    }
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">

<title>Tambah Admin — Erdi Portfolio</title>

<link rel="icon"
      href="../assets/img/logo pertofolio Erdi.png"
      type="image/png">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect"
      href="https://fonts.gstatic.com"
      crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap"
      rel="stylesheet">

<link rel="stylesheet" href="admin.css">
</head>

<body>

<div class="login-wrap">
  <div class="login-blob"></div>

  <div class="login">

    <div class="brand">
      <img src="../assets/img/logo pertofolio Erdi.png" alt="Logo Erdi">
      <span>ERDI / ADMIN</span>
    </div>

    <h1>Tambah Admin</h1>

    <?php if ($err): ?>
      <div class="error"><?= e($err) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="success"><?= e($success) ?></div>
    <?php endif; ?>

    <form method="post" autocomplete="off">

      <?= csrf_field() ?>

      <div class="field">
        <label>Username</label>
        <input
          type="text"
          name="username"
          maxlength="50"
          autocomplete="username"
          required
        >
      </div>

      <div class="field" style="margin-top:14px;">
        <label>Password</label>
        <input
          type="password"
          name="password"
          minlength="8"
          autocomplete="new-password"
          required
        >
      </div>

      <div class="field" style="margin-top:14px;">
        <label>Konfirmasi Password</label>
        <input
          type="password"
          name="password_confirm"
          minlength="8"
          autocomplete="new-password"
          required
        >
      </div>

      <div class="btn-row" style="margin-top:18px;">
        <button
          type="submit"
          style="width:100%;justify-content:center;"
        >
          Tambah Admin
        </button>
      </div>

    </form>

    <p class="hint">
      Password akan disimpan menggunakan hash dan tidak disimpan sebagai teks biasa.
    </p>

    <p class="hint">
      <a href="index.php">← Kembali ke Admin</a>
    </p>

  </div>
</div>

</body>
</html>