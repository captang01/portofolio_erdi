<?php
require_once '../config.php';
require_admin();

$tabs = [
  'dashboard'   => ['label' => 'Dashboard',   'icon' => 'DB'],
  'profile'      => ['label' => 'Profil',      'icon' => 'PR'],
  'experience'   => ['label' => 'Pengalaman',  'icon' => 'EX'],
  'skills'       => ['label' => 'Keahlian',    'icon' => 'SK'],
  'projects'     => ['label' => 'Proyek',      'icon' => 'PJ'],
  'certificates' => ['label' => 'Sertifikat',  'icon' => 'CT'],
  'settings'     => ['label' => 'Pengaturan',  'icon' => 'ST'],
];
$tab = $_GET['tab'] ?? 'dashboard';
if (!array_key_exists($tab, $tabs)) $tab = 'profile';

function flash_and_redirect($type, $msg, $tab = 'profile') {
  $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
  header("Location: index.php?tab=" . $tab);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  verify_csrf();
  $action = $_POST['action'] ?? '';

  if ($action === 'save_profile') {
    $profileRow = $pdo->query("SELECT * FROM profile WHERE id=1")->fetch();
    $photo = handle_upload('photo', 'profile', $profileRow['photo']);
    upload_feedback('profile');
    if (!valid_url($_POST['cv_url'] ?? '')) flash_and_redirect('err', 'URL CV tidak valid.', 'profile');
    $q = $pdo->prepare("UPDATE profile SET name=?, headline=?, tagline=?, location=?, education=?, status_text=?, status_badge=?, cv_url=?, short_bio=?, about=?, identity=?, photo=?, email=?, github=?, linkedin=?, instagram=? WHERE id=1");
    $q->execute([$_POST['name'], $_POST['headline'], $_POST['tagline'], $_POST['location'], $_POST['education'], $_POST['status_text'], $_POST['status_badge'], $_POST['cv_url'], $_POST['short_bio'], $_POST['about'], $_POST['identity'], $photo, $_POST['email'], $_POST['github'], $_POST['linkedin'], $_POST['instagram']]);
    if ($profileRow['photo'] && $photo !== $profileRow['photo']) delete_upload($profileRow['photo']);
    flash_and_redirect('ok', 'Profil berhasil diperbarui.', 'profile');
  }

  if ($action === 'save_exp') {
    $id = (int)($_POST['id'] ?? 0);
    $existingLogo = null;
    if ($id > 0) {
      $row = $pdo->prepare("SELECT logo FROM experiences WHERE id=?");
      $row->execute([$id]);
      $existingLogo = $row->fetchColumn();
    }
    $logo = handle_upload('logo', 'experience', $existingLogo);
    upload_feedback('experience');
    if ($id > 0) {
      $q = $pdo->prepare("UPDATE experiences SET role=?, company=?, period=?, description=?, logo=?, sort_order=? WHERE id=?");
      $q->execute([$_POST['role'], $_POST['company'], $_POST['period'], $_POST['description'], $logo, (int)$_POST['sort_order'], $id]);
      if ($existingLogo && $logo !== $existingLogo) delete_upload($existingLogo);
      flash_and_redirect('ok', 'Pengalaman berhasil diperbarui.', 'experience');
    } else {
      $q = $pdo->prepare("INSERT INTO experiences(role, company, period, description, logo, sort_order) VALUES(?,?,?,?,?,?)");
      $q->execute([$_POST['role'], $_POST['company'], $_POST['period'], $_POST['description'], $logo, (int)$_POST['sort_order']]);
      flash_and_redirect('ok', 'Pengalaman berhasil ditambahkan.', 'experience');
    }
  }

  if ($action === 'delete_exp') {
    $st = $pdo->prepare("SELECT logo FROM experiences WHERE id=?");
    $st->execute([(int)$_POST['id']]);
    $oldLogo = $st->fetchColumn();
    $q = $pdo->prepare("DELETE FROM experiences WHERE id=?");
    $q->execute([(int)$_POST['id']]);
    delete_upload($oldLogo);
    flash_and_redirect('ok', 'Pengalaman berhasil dihapus.', 'experience');
  }

  if ($action === 'save_skill') {
    $id = (int)($_POST['id'] ?? 0);
    $existingLogo = null;
    if ($id > 0) {
      $row = $pdo->prepare("SELECT logo FROM skills WHERE id=?");
      $row->execute([$id]);
      $existingLogo = $row->fetchColumn();
    }
    $logo = handle_upload('logo', 'skill', $existingLogo);
    upload_feedback('skills');
    if ($id > 0) {
      $q = $pdo->prepare("UPDATE skills SET category=?, name=?, logo=? WHERE id=?");
      $q->execute([$_POST['category'], $_POST['name'], $logo, $id]);
      if ($existingLogo && $logo !== $existingLogo) delete_upload($existingLogo);
      flash_and_redirect('ok', 'Keahlian berhasil diperbarui.', 'skills');
    } else {
      $q = $pdo->prepare("INSERT INTO skills(category, name, logo) VALUES(?,?,?)");
      $q->execute([$_POST['category'], $_POST['name'], $logo]);
      flash_and_redirect('ok', 'Keahlian berhasil ditambahkan.', 'skills');
    }
  }

  if ($action === 'delete_skill') {
    $st = $pdo->prepare("SELECT logo FROM skills WHERE id=?");
    $st->execute([(int)$_POST['id']]);
    $oldLogo = $st->fetchColumn();
    $q = $pdo->prepare("DELETE FROM skills WHERE id=?");
    $q->execute([(int)$_POST['id']]);
    delete_upload($oldLogo);
    flash_and_redirect('ok', 'Keahlian berhasil dihapus.', 'skills');
  }

  if ($action === 'save_project') {
    $id = (int)($_POST['id'] ?? 0);
    $existingImg = null;
    if ($id > 0) {
      $row = $pdo->prepare("SELECT image FROM projects WHERE id=?");
      $row->execute([$id]);
      $existingImg = $row->fetchColumn();
    }
    $image = handle_upload('image', 'project', $existingImg);
    upload_feedback('projects');
    if (!valid_url($_POST['url'] ?? '') || !valid_url($_POST['github_url'] ?? '')) flash_and_redirect('err', 'URL proyek atau GitHub tidak valid.', 'projects');
    if ($id > 0) {
      $q = $pdo->prepare("UPDATE projects SET name=?, description=?, tags=?, url=?, github_url=?, details=?, image=?, sort_order=? WHERE id=?");
      $q->execute([$_POST['name'], $_POST['description'], $_POST['tags'], $_POST['url'], $_POST['github_url'], $_POST['details'], $image, (int)$_POST['sort_order'], $id]);
      if ($existingImg && $image !== $existingImg) delete_upload($existingImg);
      flash_and_redirect('ok', 'Proyek berhasil diperbarui.', 'projects');
    } else {
      $q = $pdo->prepare("INSERT INTO projects(name, description, tags, url, github_url, details, image, sort_order) VALUES(?,?,?,?,?,?,?,?)");
      $q->execute([$_POST['name'], $_POST['description'], $_POST['tags'], $_POST['url'], $_POST['github_url'], $_POST['details'], $image, (int)$_POST['sort_order']]);
      flash_and_redirect('ok', 'Proyek berhasil ditambahkan.', 'projects');
    }
  }

  if ($action === 'delete_project') {
    $st = $pdo->prepare("SELECT image FROM projects WHERE id=?");
    $st->execute([(int)$_POST['id']]);
    $oldImage = $st->fetchColumn();
    $q = $pdo->prepare("DELETE FROM projects WHERE id=?");
    $q->execute([(int)$_POST['id']]);
    delete_upload($oldImage);
    flash_and_redirect('ok', 'Proyek berhasil dihapus.', 'projects');
  }

  if ($action === 'save_cert') {
    $id = (int)($_POST['id'] ?? 0);
    $existingImg = null;
    if ($id > 0) {
      $row = $pdo->prepare("SELECT image FROM certificates WHERE id=?");
      $row->execute([$id]);
      $existingImg = $row->fetchColumn();
    }
    $image = handle_upload('image', 'cert', $existingImg);
    upload_feedback('certificates');
    if (!valid_url($_POST['url'] ?? '')) flash_and_redirect('err', 'URL sertifikat tidak valid.', 'certificates');
    if ($id > 0) {
      $q = $pdo->prepare("UPDATE certificates SET title=?, issuer=?, issued_date=?, image=?, url=?, sort_order=? WHERE id=?");
      $q->execute([$_POST['title'], $_POST['issuer'], $_POST['issued_date'], $image, $_POST['url'], (int)$_POST['sort_order'], $id]);
      if ($existingImg && $image !== $existingImg) delete_upload($existingImg);
      flash_and_redirect('ok', 'Sertifikat berhasil diperbarui.', 'certificates');
    } else {
      $q = $pdo->prepare("INSERT INTO certificates(title, issuer, issued_date, image, url, sort_order) VALUES(?,?,?,?,?,?)");
      $q->execute([$_POST['title'], $_POST['issuer'], $_POST['issued_date'], $image, $_POST['url'], (int)$_POST['sort_order']]);
      flash_and_redirect('ok', 'Sertifikat berhasil ditambahkan.', 'certificates');
    }
  }

  if ($action === 'delete_cert') {
    $st = $pdo->prepare("SELECT image FROM certificates WHERE id=?");
    $st->execute([(int)$_POST['id']]);
    $oldImage = $st->fetchColumn();
    $q = $pdo->prepare("DELETE FROM certificates WHERE id=?");
    $q->execute([(int)$_POST['id']]);
    delete_upload($oldImage);
    flash_and_redirect('ok', 'Sertifikat berhasil dihapus.', 'certificates');
  }

  if ($action === 'change_password') {
    $cur = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $st = $pdo->prepare("SELECT * FROM admins WHERE id=?");
    $st->execute([$_SESSION['admin_id']]);
    $adm = $st->fetch();
    if (!$adm || !password_verify($cur, $adm['password'])) {
      flash_and_redirect('err', 'Password saat ini salah.', 'settings');
    } elseif (strlen($new) < 6) {
      flash_and_redirect('err', 'Password baru minimal 6 karakter.', 'settings');
    } elseif ($new !== $confirm) {
      flash_and_redirect('err', 'Konfirmasi password baru tidak cocok.', 'settings');
    } else {
      $hash = password_hash($new, PASSWORD_DEFAULT);
      $q = $pdo->prepare("UPDATE admins SET password=? WHERE id=?");
      $q->execute([$hash, $adm['id']]);
      flash_and_redirect('ok', 'Password berhasil diubah.', 'settings');
    }
  }
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$profile = $pdo->query("SELECT * FROM profile WHERE id=1")->fetch();
$experiences = $pdo->query("SELECT * FROM experiences ORDER BY sort_order, id")->fetchAll();
$skills = $pdo->query("SELECT * FROM skills ORDER BY category, id")->fetchAll();
$projects = $pdo->query("SELECT * FROM projects ORDER BY sort_order, id")->fetchAll();
$certificates = $pdo->query("SELECT * FROM certificates ORDER BY sort_order, id")->fetchAll();
$recentProjects = array_slice($projects, 0, 3);
$recentExperiences = array_slice($experiences, 0, 3);
$stAdm = $pdo->prepare("SELECT username FROM admins WHERE id=?");
$stAdm->execute([$_SESSION['admin_id']]);
$admin = $stAdm->fetch();

$editExp = null;
if ($tab === 'experience' && isset($_GET['edit'])) {
  $st = $pdo->prepare("SELECT * FROM experiences WHERE id=?");
  $st->execute([(int)$_GET['edit']]);
  $editExp = $st->fetch();
}
$editSkill = null;
if ($tab === 'skills' && isset($_GET['edit'])) {
  $st = $pdo->prepare("SELECT * FROM skills WHERE id=?");
  $st->execute([(int)$_GET['edit']]);
  $editSkill = $st->fetch();
}
$editProject = null;
if ($tab === 'projects' && isset($_GET['edit'])) {
  $st = $pdo->prepare("SELECT * FROM projects WHERE id=?");
  $st->execute([(int)$_GET['edit']]);
  $editProject = $st->fetch();
}
$editCert = null;
if ($tab === 'certificates' && isset($_GET['edit'])) {
  $st = $pdo->prepare("SELECT * FROM certificates WHERE id=?");
  $st->execute([(int)$_GET['edit']]);
  $editCert = $st->fetch();
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Admin — <?= e($profile['name']) ?></title>
<link rel="icon" href="../assets/img/logo pertofolio Erdi.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="admin-shell">

  <aside class="sidebar">
    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <div class="sidebar-brand"><img src="../assets/img/logo pertofolio Erdi.png" alt="Logo Erdi"><span>ERDI / ADMIN</span></div>
    <label for="menu-toggle" class="menu-toggle-label">☰</label>
    <nav class="sidebar-nav">
      <?php foreach ($tabs as $key => $t): ?>
        <a href="index.php?tab=<?= $key ?>" class="<?= $tab === $key ? 'active' : '' ?>"><span class="ic"><?= $t['icon'] ?></span><?= $t['label'] ?></a>
      <?php endforeach; ?>
      <div class="sidebar-foot">
        <a href="../" target="_blank">↗ Lihat Portfolio</a>
        <form method="post" action="logout.php" class="logout-form">
          <?= csrf_field() ?>
          <button type="submit">⏻ Keluar (<?= e($admin['username'] ?? '') ?>)</button>
        </form>
      </div>
    </nav>
  </aside>

  <div class="main">
    <div class="topbar">
      <h1><?= e($tabs[$tab]['label']) ?></h1>
      <div class="topbar-right">
        <span>Masuk sebagai <b><?= e($admin['username'] ?? '') ?></b></span>
        <a href="../" target="_blank">Lihat Portfolio ↗</a>
      </div>
    </div>

    <div class="content">
      <?php if ($flash): ?>
        <div class="flash <?= $flash['type'] === 'ok' ? 'ok' : 'err' ?>"><?= e($flash['msg']) ?></div>
      <?php endif; ?>

      <?php if ($tab === 'dashboard'): ?>
        <div class="welcome-panel">
          <div><span class="section-kicker">ERDI / ADMIN</span><h2>Welcome back, <?= e($admin['username'] ?? 'Admin') ?></h2><p>Kelola portfolio, pengalaman, proyek, skill, dan sertifikat dari satu tempat.</p></div>
          <a class="btn" href="../" target="_blank">Lihat Portfolio ↗</a>
        </div>
        <div class="admin-stats">
          <a class="admin-stat" href="index.php?tab=projects"><span>Projects</span><b><?= count($projects) ?></b><small>Konten proyek</small></a>
          <a class="admin-stat" href="index.php?tab=experience"><span>Experiences</span><b><?= count($experiences) ?></b><small>Riwayat kerja</small></a>
          <a class="admin-stat" href="index.php?tab=certificates"><span>Certificates</span><b><?= count($certificates) ?></b><small>Bukti belajar</small></a>
          <a class="admin-stat" href="index.php?tab=skills"><span>Skills</span><b><?= count($skills) ?></b><small>Tools &amp; kemampuan</small></a>
        </div>
        <div class="dashboard-columns">
          <div class="panel"><h2>Recent Projects</h2><div class="list"><?php foreach ($recentProjects as $project): ?><div class="list-row"><div class="info"><b><?= e($project['name']) ?></b><span><?= e($project['tags']) ?></span></div><a href="index.php?tab=projects&amp;edit=<?= (int)$project['id'] ?>">Edit</a></div><?php endforeach; ?><?php if (!$recentProjects): ?><div class="empty-note">Belum ada proyek.</div><?php endif; ?></div></div>
          <div class="panel"><h2>Recent Experiences</h2><div class="list"><?php foreach ($recentExperiences as $experience): ?><div class="list-row"><div class="info"><b><?= e($experience['role']) ?></b><span><?= e($experience['company']) ?></span></div><a href="index.php?tab=experience&amp;edit=<?= (int)$experience['id'] ?>">Edit</a></div><?php endforeach; ?><?php if (!$recentExperiences): ?><div class="empty-note">Belum ada pengalaman.</div><?php endif; ?></div></div>
        </div>
        <div class="quick-actions"><a class="btn" href="index.php?tab=projects">+ Tambah Proyek</a><a class="btn btn-secondary" href="index.php?tab=experience">+ Tambah Pengalaman</a><a class="btn btn-secondary" href="index.php?tab=profile">Edit Profil</a></div>

      <?php elseif ($tab === 'profile'): ?>
        <div class="panel">
          <h2>Profil &amp; Foto</h2>
          <p class="panel-sub">Informasi ini tampil di bagian hero dan kontak website kamu. Field opsional (tagline, badge, lokasi, pendidikan, status, CV) boleh dikosongkan — otomatis disembunyikan di halaman depan kalau kosong.</p>
          <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_profile">
            <div class="form-grid">
              <div class="field full">
                <label>Nama</label>
                <input name="name" required value="<?= e($profile['name']) ?>">
              </div>
              <div class="field full">
                <label>Headline</label>
                <input name="headline" value="<?= e($profile['headline']) ?>">
              </div>
              <div class="field"><label>Tagline (teks vertikal di hero)</label><input name="tagline" placeholder="Teknologi Itu Indah." value="<?= e($profile['tagline'] ?? '') ?>"></div>
              <div class="field"><label>Badge Status (dekat foto)</label><input name="status_badge" placeholder="Terbuka untuk Peluang" value="<?= e($profile['status_badge'] ?? '') ?>"></div>
              <div class="field"><label>Lokasi</label><input name="location" placeholder="Tegal, Jawa Tengah" value="<?= e($profile['location'] ?? '') ?>"></div>
              <div class="field"><label>Pendidikan</label><input name="education" placeholder="SMK Negeri 1 Adiwerna — TJKT" value="<?= e($profile['education'] ?? '') ?>"></div>
              <div class="field"><label>Status</label><input name="status_text" placeholder="Pelajar" value="<?= e($profile['status_text'] ?? '') ?>"></div>
              <div class="field"><label>Link CV (opsional)</label><input name="cv_url" placeholder="https://..." value="<?= e($profile['cv_url'] ?? '') ?>"></div>
              <div class="field full">
                <label>Foto Profil</label>
                <input type="file" name="photo" accept="image/jpeg,image/png,image/webp">
                <?php if ($profile['photo']): ?><img class="preview" src="../<?= e($profile['photo']) ?>" alt="Foto profil"><?php endif; ?>
              </div>
              <div class="field full">
                <label>Deskripsi Singkat</label>
                <textarea name="short_bio"><?= e($profile['short_bio']) ?></textarea>
              </div>
              <div class="field full">
                <label>Identitas di Kartu Profil</label>
                <textarea name="identity" rows="4" placeholder="Tuliskan identitas singkat yang muncul saat kartu profil dibalik."><?= e($profile['identity'] ?? '') ?></textarea>
                <small class="field-help">Teks ini tampil di sisi belakang kartu foto saat diklik.</small>
              </div>
              <div class="field full">
                <label>Tentang</label>
                <textarea name="about" rows="6"><?= e($profile['about']) ?></textarea>
              </div>
              <div class="field"><label>Email</label><input name="email" value="<?= e($profile['email']) ?>"></div>
              <div class="field"><label>GitHub</label><input name="github" value="<?= e($profile['github']) ?>"></div>
              <div class="field"><label>LinkedIn</label><input name="linkedin" value="<?= e($profile['linkedin']) ?>"></div>
              <div class="field"><label>Instagram</label><input name="instagram" value="<?= e($profile['instagram']) ?>"></div>
            </div>
            <div class="btn-row"><button type="submit">Simpan Profil</button></div>
          </form>
        </div>

      <?php elseif ($tab === 'experience'): ?>
        <div class="panel">
          <h2><?= $editExp ? 'Edit Pengalaman' : 'Tambah Pengalaman' ?></h2>
          <p class="panel-sub"><?= $editExp ? 'Ubah data pengalaman lalu simpan.' : 'Isi form untuk menambah pengalaman baru.' ?></p>
          <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_exp">
            <input type="hidden" name="id" value="<?= $editExp ? (int)$editExp['id'] : 0 ?>">
            <div class="form-grid">
              <div class="field"><label>Posisi</label><input name="role" required value="<?= e($editExp['role'] ?? '') ?>"></div>
              <div class="field"><label>Perusahaan / Institusi</label><input name="company" required value="<?= e($editExp['company'] ?? '') ?>"></div>
              <div class="field"><label>Periode</label><input name="period" placeholder="Jul 2026 — Sekarang" required value="<?= e($editExp['period'] ?? '') ?>"></div>
              <div class="field"><label>Urutan</label><input type="number" name="sort_order" value="<?= e($editExp['sort_order'] ?? 10) ?>"></div>
              <div class="field full">
                <label>Foto / Logo (opsional)</label>
                <input type="file" name="logo" accept="image/jpeg,image/png,image/webp">
                <small class="field-help">Gunakan logo perusahaan, institusi, atau foto yang mewakili pengalaman ini.</small>
                <?php if (!empty($editExp['logo'])): ?><img class="preview" src="../<?= e($editExp['logo']) ?>" alt="Logo pengalaman"><?php endif; ?>
              </div>
              <div class="field full"><label>Deskripsi</label><textarea name="description" rows="5" required><?= e($editExp['description'] ?? '') ?></textarea></div>
            </div>
            <div class="btn-row">
              <button type="submit"><?= $editExp ? 'Simpan Perubahan' : 'Tambah Pengalaman' ?></button>
              <?php if ($editExp): ?><a class="btn btn-secondary" href="index.php?tab=experience">Batal</a><?php endif; ?>
            </div>
          </form>
        </div>
        <div class="panel">
          <h2>Pengalaman Saat Ini</h2>
          <div class="list">
            <?php foreach ($experiences as $x): ?>
              <div class="list-row">
                <div class="thumb"><?php if (!empty($x['logo'])): ?><img src="../<?= e($x['logo']) ?>" alt=""><?php else: ?>EX<?php endif; ?></div>
                <div class="info"><b><?= e($x['role']) ?></b><span><?= e($x['company']) ?> · <?= e($x['period']) ?></span></div>
                <div class="row-actions">
                  <a href="index.php?tab=experience&amp;edit=<?= (int)$x['id'] ?>">Edit</a>
                  <form method="post" onsubmit="return confirm('Hapus pengalaman ini?');" style="margin:0;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_exp">
                    <input type="hidden" name="id" value="<?= (int)$x['id'] ?>">
                    <button type="submit" class="del">Hapus</button>
                  </form>
                </div>
              </div>
            <?php endforeach; ?>
            <?php if (!$experiences): ?><div class="empty-note">Belum ada pengalaman.</div><?php endif; ?>
          </div>
        </div>

      <?php elseif ($tab === 'skills'): ?>
        <div class="panel">
          <h2><?= $editSkill ? 'Edit Keahlian' : 'Tambah Keahlian' ?></h2>
          <p class="panel-sub"><?= $editSkill ? 'Ubah data keahlian lalu simpan.' : 'Tambahkan keahlian baru dan logo yang sesuai.' ?></p>
          <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_skill">
            <input type="hidden" name="id" value="<?= $editSkill ? (int)$editSkill['id'] : 0 ?>">
            <div class="form-grid">
              <div class="field"><label>Kategori</label><input name="category" required value="<?= e($editSkill['category'] ?? '') ?>" placeholder="Web Development"></div>
              <div class="field"><label>Nama Keahlian</label><input name="name" required value="<?= e($editSkill['name'] ?? '') ?>" placeholder="PHP"></div>
              <div class="field full">
                <label>Logo Keahlian (opsional)</label>
                <input type="file" name="logo" accept="image/jpeg,image/png,image/webp,image/svg+xml">
                <?php if (!empty($editSkill['logo'])): ?><img class="preview" src="../<?= e($editSkill['logo']) ?>" alt="Logo keahlian"><?php endif; ?>
              </div>
            </div>
            <div class="btn-row">
              <button type="submit"><?= $editSkill ? 'Simpan Perubahan' : 'Tambah Keahlian' ?></button>
              <?php if ($editSkill): ?><a class="btn btn-secondary" href="index.php?tab=skills">Batal</a><?php endif; ?>
            </div>
          </form>
        </div>
        <div class="panel">
          <h2>Daftar Keahlian Saat Ini</h2>
          <div class="list">
            <?php foreach ($skills as $s): ?>
              <div class="list-row">
                <div class="thumb"><?php if (!empty($s['logo'])): ?><img src="../<?= e($s['logo']) ?>" alt=""><?php else: ?><?= e(strtoupper(substr($s['name'], 0, 2))) ?><?php endif; ?></div>
                <div class="info"><b><?= e($s['name']) ?></b><span><?= e($s['category']) ?></span></div>
                <div class="row-actions">
                  <a href="index.php?tab=skills&amp;edit=<?= (int)$s['id'] ?>">Edit</a>
                  <form method="post" onsubmit="return confirm('Hapus keahlian ini?');" style="margin:0;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_skill">
                    <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                    <button type="submit" class="del">Hapus</button>
                  </form>
                </div>
              </div>
            <?php endforeach; ?>
            <?php if (!$skills): ?><div class="empty-note">Belum ada keahlian.</div><?php endif; ?>
          </div>
        </div>

      <?php elseif ($tab === 'projects'): ?>
        <div class="panel">
          <h2><?= $editProject ? 'Edit Proyek' : 'Tambah Proyek' ?></h2>
          <p class="panel-sub"><?= $editProject ? 'Ubah data proyek. Biarkan foto kosong jika tidak ingin menggantinya.' : 'Isi form untuk menambah proyek baru, lengkap dengan foto.' ?></p>
          <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_project">
            <input type="hidden" name="id" value="<?= $editProject ? (int)$editProject['id'] : 0 ?>">
            <div class="form-grid">
              <div class="field full"><label>Nama Proyek</label><input name="name" required value="<?= e($editProject['name'] ?? '') ?>"></div>
              <div class="field full"><label>Deskripsi</label><textarea name="description" rows="4" required><?= e($editProject['description'] ?? '') ?></textarea></div>
              <div class="field"><label>Tags (pisahkan dengan koma)</label><input name="tags" placeholder="PHP, MySQL, Docker" value="<?= e($editProject['tags'] ?? '') ?>"></div>
              <div class="field"><label>URL (opsional)</label><input name="url" value="<?= e($editProject['url'] ?? '') ?>"></div>
              <div class="field"><label>GitHub (opsional)</label><input name="github_url" type="url" placeholder="https://github.com/..." value="<?= e($editProject['github_url'] ?? '') ?>"></div>
              <div class="field"><label>Urutan</label><input type="number" name="sort_order" value="<?= e($editProject['sort_order'] ?? 10) ?>"></div>
              <div class="field full"><label>Detail Proyek</label><textarea name="details" rows="4" placeholder="Tantangan, solusi, arsitektur, dan fitur utama."><?= e($editProject['details'] ?? '') ?></textarea></div>
              <div class="field">
                <label>Foto Proyek</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                <?php if (!empty($editProject['image'])): ?><img class="preview-wide" src="../<?= e($editProject['image']) ?>" alt="Foto proyek"><?php endif; ?>
              </div>
            </div>
            <div class="btn-row">
              <button type="submit"><?= $editProject ? 'Simpan Perubahan' : 'Tambah Proyek' ?></button>
              <?php if ($editProject): ?><a class="btn btn-secondary" href="index.php?tab=projects">Batal</a><?php endif; ?>
            </div>
          </form>
        </div>
        <div class="panel">
          <h2>Proyek Saat Ini</h2>
          <div class="list">
            <?php foreach ($projects as $p): ?>
              <div class="list-row">
                <div class="thumb"><?php if (!empty($p['image'])): ?><img src="../<?= e($p['image']) ?>" alt=""><?php else: ?>—<?php endif; ?></div>
                <div class="info"><b><?= e($p['name']) ?></b><span><?= e($p['tags']) ?></span></div>
                <div class="row-actions">
                  <a href="index.php?tab=projects&amp;edit=<?= (int)$p['id'] ?>">Edit</a>
                  <form method="post" onsubmit="return confirm('Hapus proyek ini?');" style="margin:0;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_project">
                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                    <button type="submit" class="del">Hapus</button>
                  </form>
                </div>
              </div>
            <?php endforeach; ?>
            <?php if (!$projects): ?><div class="empty-note">Belum ada proyek.</div><?php endif; ?>
          </div>
        </div>

      <?php elseif ($tab === 'certificates'): ?>
        <div class="panel">
          <h2><?= $editCert ? 'Edit Sertifikat' : 'Tambah Sertifikat' ?></h2>
          <p class="panel-sub"><?= $editCert ? 'Ubah data sertifikat. Biarkan foto kosong jika tidak ingin menggantinya.' : 'Tambahkan sertifikat baru lengkap dengan foto/scan-nya.' ?></p>
          <form method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save_cert">
            <input type="hidden" name="id" value="<?= $editCert ? (int)$editCert['id'] : 0 ?>">
            <div class="form-grid">
              <div class="field full"><label>Judul Sertifikat</label><input name="title" required value="<?= e($editCert['title'] ?? '') ?>"></div>
              <div class="field"><label>Penerbit</label><input name="issuer" placeholder="Red Hat, TryHackMe, dsb." value="<?= e($editCert['issuer'] ?? '') ?>"></div>
              <div class="field"><label>Tanggal / Tahun</label><input name="issued_date" placeholder="2026" value="<?= e($editCert['issued_date'] ?? '') ?>"></div>
              <div class="field"><label>URL Sertifikat (opsional)</label><input name="url" value="<?= e($editCert['url'] ?? '') ?>"></div>
              <div class="field"><label>Urutan</label><input type="number" name="sort_order" value="<?= e($editCert['sort_order'] ?? 10) ?>"></div>
              <div class="field full">
                <label>Foto / Scan Sertifikat</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp">
                <?php if (!empty($editCert['image'])): ?><img class="preview-wide" src="../<?= e($editCert['image']) ?>" alt="Foto sertifikat"><?php endif; ?>
              </div>
            </div>
            <div class="btn-row">
              <button type="submit"><?= $editCert ? 'Simpan Perubahan' : 'Tambah Sertifikat' ?></button>
              <?php if ($editCert): ?><a class="btn btn-secondary" href="index.php?tab=certificates">Batal</a><?php endif; ?>
            </div>
          </form>
        </div>
        <div class="panel">
          <h2>Sertifikat Saat Ini</h2>
          <div class="list">
            <?php foreach ($certificates as $c): ?>
              <div class="list-row">
                <div class="thumb"><?php if (!empty($c['image'])): ?><img src="../<?= e($c['image']) ?>" alt=""><?php else: ?>—<?php endif; ?></div>
                <div class="info"><b><?= e($c['title']) ?></b><span><?= e($c['issuer']) ?> · <?= e($c['issued_date']) ?></span></div>
                <div class="row-actions">
                  <a href="index.php?tab=certificates&amp;edit=<?= (int)$c['id'] ?>">Edit</a>
                  <form method="post" onsubmit="return confirm('Hapus sertifikat ini?');" style="margin:0;">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete_cert">
                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                    <button type="submit" class="del">Hapus</button>
                  </form>
                </div>
              </div>
            <?php endforeach; ?>
            <?php if (!$certificates): ?><div class="empty-note">Belum ada sertifikat.</div><?php endif; ?>
          </div>
        </div>

      <?php elseif ($tab === 'settings'): ?>
        <div class="panel">
          <h2>Ganti Password Admin</h2>
          <p class="panel-sub">Masuk sebagai <b><?= e($admin['username'] ?? '') ?></b>. Password minimal 6 karakter.</p>
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="change_password">
            <div class="form-grid">
              <div class="field full"><label>Password Saat Ini</label><input type="password" name="current_password" required></div>
              <div class="field"><label>Password Baru</label><input type="password" name="new_password" required minlength="6"></div>
              <div class="field"><label>Konfirmasi Password Baru</label><input type="password" name="confirm_password" required minlength="6"></div>
            </div>
            <div class="btn-row"><button type="submit">Ubah Password</button></div>
          </form>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
