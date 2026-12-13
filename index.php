<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

require_once __DIR__.'/config.php';

$profile = $pdo->query("SELECT * FROM profile WHERE id=1")->fetch();
$experiences = $pdo->query("SELECT * FROM experiences ORDER BY sort_order ASC, id DESC")->fetchAll();
$projects = $pdo->query("SELECT * FROM projects ORDER BY sort_order ASC, id DESC")->fetchAll();
$certificates = $pdo->query("SELECT * FROM certificates ORDER BY sort_order ASC, id DESC")->fetchAll();
$skills = $pdo->query("SELECT * FROM skills ORDER BY category, id")->fetchAll();

function pf($p, $k) { return trim((string)($p[$k] ?? '')); }

$tagline     = pf($profile, 'tagline');
$location    = pf($profile, 'location');
$education   = pf($profile, 'education');
$statusText  = pf($profile, 'status_text');
$statusBadge = pf($profile, 'status_badge');
$cvUrl       = pf($profile, 'cv_url');
$hasInfoCard = $location || $education || $statusText;
$projectCount = count($projects);
$skillCount = count($skills);
$certificateCount = count($certificates);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($profile['name']) ?> — Portfolio</title>
<meta name="description" content="Portfolio <?= e($profile['name']) ?> — web development, technical support, Linux, networking, dan infrastructure.">
<meta name="theme-color" content="#050b1a">
<meta property="og:title" content="<?= e($profile['name']) ?> — Portfolio">
<meta property="og:description" content="<?= e($profile['short_bio']) ?>">
<meta property="og:type" content="website">
<link rel="canonical" href="<?= e((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/'), '/') . '/') ?>">
<link rel="icon" href="assets/img/logo pertofolio Erdi.png" type="image/png">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
<script>
(function(){
  var saved = localStorage.getItem('theme');
  if (saved === 'light') document.documentElement.setAttribute('data-theme','light');
})();
</script>
</head>
<body>

<div id="video-background" class="bg-field" aria-hidden="true">
  <video
    class="bg-video"
    muted
    autoplay
    loop
    playsinline
    preload="auto"
  >
    <source src="assets/bg/minecraft-aquarium.1920x1080.mp4" type="video/mp4">
  </video>
</div>

<header>
  <div class="wrap nav">
    <a class="logo" href="#"><img class="brand-logo-image" src="assets/img/logo pertofolio Erdi.png" alt="Logo <?= e($profile['name']) ?>"><span><?= e($profile['name']) ?></span></a>
    <input type="checkbox" id="nav-toggle" class="nav-toggle">
    <label for="nav-toggle" class="nav-toggle-label" aria-label="Buka menu"><span></span></label>
    <nav class="links">
      <a href="#top" class="active">Beranda</a>
      <a href="#about">Tentang</a>
      <a href="#services">Layanan</a>
      <a href="#experience">Pengalaman</a>
      <a href="#projects">Proyek</a>
      <a href="#skills">Keahlian</a>
      <a href="#contact">Kontak</a>
    </nav>
    <div class="nav-right">
      <button class="theme-toggle" type="button" onclick="var r=document.documentElement,cur=r.getAttribute('data-theme');if(cur==='light'){r.removeAttribute('data-theme');localStorage.setItem('theme','dark');}else{r.setAttribute('data-theme','light');localStorage.setItem('theme','light');}" aria-label="Ganti tema">
        <svg class="icon icon-moon" viewBox="0 0 24 24"><path d="M21 12.6A9 9 0 1 1 11.4 3a7 7 0 0 0 9.6 9.6Z"/></svg>
        <svg class="icon icon-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
      </button>
      <?php if ($cvUrl): ?><a class="btn-cv" href="<?= e($cvUrl) ?>" target="_blank" rel="noopener"><svg class="icon" viewBox="0 0 24 24" style="width:15px;height:15px;"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>Download CV</a><?php endif; ?>
    </div>
  </div>
</header>

<main id="top">
<section class="hero"><div class="wrap hero-grid">
  <div>
    <div class="badge"><span class="dot"></span>Available for meaningful work</div>
    <h1><?= e($profile['name']) ?></h1>
    <div class="role"><span class="typing-prefix">I build with </span><span class="typing-text" data-typing='["Web Development","Technical Support","Linux Enthusiast"]'>Web Development</span><span class="typing-caret">|</span></div>
    <p class="lede"><?= e($profile['short_bio']) ?></p>
    <div class="hero-cta">
      <a class="btn btn-primary" href="#projects"><svg class="icon" viewBox="0 0 24 24" style="width:16px;height:16px;"><path d="m8 6-6 6 6 6M16 6l6 6-6 6"/></svg>Lihat Proyek</a>
      <?php if ($cvUrl): ?><a class="btn btn-ghost" href="<?= e($cvUrl) ?>" target="_blank" rel="noopener"><svg class="icon" viewBox="0 0 24 24" style="width:16px;height:16px;"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>Download CV</a><?php endif; ?>
    </div>
    <div class="hero-metrics" aria-label="Portfolio statistics">
      <div><strong><?= $projectCount ?>+</strong><span>Projects</span></div>
      <div><strong><?= $skillCount ?>+</strong><span>Skills</span></div>
      <div><strong><?= $certificateCount ?>+</strong><span>Certifications</span></div>
      <div><strong><?= count($experiences) ?>+</strong><span>Experiences</span></div>
    </div>
    <div class="social-row">
      <?php if(!empty($profile['github'])): ?><a href="<?= e($profile['github']) ?>" target="_blank" rel="noopener" aria-label="GitHub"><svg class="icon" viewBox="0 0 24 24"><path d="M9 19c-4 1.2-4-2-6-2m12 4v-3.2c0-.9.3-1.5.7-1.8-2.6-.3-5.3-1.3-5.3-5.8 0-1.3.5-2.3 1.2-3.1-.1-.3-.5-1.5.1-3.2 0 0 1-.3 3.3 1.2a11 11 0 0 1 6 0c2.3-1.5 3.3-1.2 3.3-1.2.6 1.7.2 2.9.1 3.2.8.8 1.2 1.9 1.2 3.1 0 4.5-2.7 5.5-5.4 5.8.4.4.8 1.1.8 2.2V21"/></svg></a><?php endif; ?>
      <?php if(!empty($profile['linkedin'])): ?><a href="<?= e($profile['linkedin']) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M7.5 10.5v6M7.5 7.5v.01M12 16.5v-3.7c0-1.5 1-2.3 2.3-2.3 1.2 0 2.2.8 2.2 2.3v3.7"/></svg></a><?php endif; ?>
      <?php if(!empty($profile['instagram'])): ?><a href="<?= e($profile['instagram']) ?>" target="_blank" rel="noopener" aria-label="Instagram"><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="3.5"/><path d="M17 7v.01"/></svg></a><?php endif; ?>
      <a href="mailto:<?= e($profile['email']) ?>" aria-label="Email"><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg></a>
    </div>
  </div>

  <div class="hero-photo-wrap">
    <?php if ($statusBadge): ?><div class="status-badge"><span class="dot"></span><?= e($statusBadge) ?></div><?php endif; ?>
    <div class="profile-card" role="button" tabindex="0" aria-label="Buka identitas profil" aria-pressed="false">
      <div class="profile-card-inner">
        <div class="profile-card-face profile-card-front">
          <div class="hero-photo-glow"></div>
          <?php if (!empty($profile['photo'])): ?><img src="<?= e($profile['photo']) ?>" alt="<?= e($profile['name']) ?>" decoding="async" fetchpriority="high"><?php else: ?><div class="photo-placeholder"><span><?= e(strtoupper(substr($profile['name'],0,1))) ?></span><small>Tambahkan foto<br>melalui Admin</small></div><?php endif; ?>
        </div>
        <div class="profile-card-face profile-card-back">
          <h2><?= e($profile['name']) ?></h2>
          <p class="identity-role"><?= e($profile['headline']) ?></p>
          <?php if (!empty($profile['identity'])): ?><p class="identity-copy"><?= nl2br(e($profile['identity'])) ?></p><?php endif; ?>
          <div class="identity-meta">
            <?php if ($location): ?><span><?= e($location) ?></span><?php endif; ?>
            <?php if ($education): ?><span><?= e($education) ?></span><?php endif; ?>
            <?php if ($statusText): ?><span><?= e($statusText) ?></span><?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    <?php if ($hasInfoCard): ?>
    <div class="info-card">
      <?php if ($location): ?><div class="info-row"><svg class="icon" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.3"/></svg><b><?= e($location) ?></b></div><?php endif; ?>
      <?php if ($education): ?><div class="info-row"><svg class="icon" viewBox="0 0 24 24"><path d="m2 9 10-5 10 5-10 5-10-5Z"/><path d="M6 11v5c0 1.2 2.7 2.5 6 2.5s6-1.3 6-2.5v-5"/></svg><b><?= e($education) ?></b></div><?php endif; ?>
      <?php if ($statusText): ?><div class="info-row"><svg class="icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2"/></svg><b><?= e($statusText) ?></b></div><?php endif; ?>
    </div>
    <?php endif; ?>
    <?php if ($tagline): ?><div class="hero-tagline"><?= e($tagline) ?></div><?php endif; ?>
  </div>
</div></section>

<section id="about"><div class="wrap">
  <div class="section-eyebrow">Tentang Saya</div>
  <div class="section-head"><h2>Kenalan Lebih Dekat</h2></div>
  <div class="about-layout">
    <div class="about-text">
      <p>
        <?php
          $about = trim($profile['about']);
          $sentences = preg_split('/(?<=[.!?])\s+/', $about, -1, PREG_SPLIT_NO_EMPTY);
          $firstPart = implode(' ', array_slice($sentences, 0, 2));
          $restPart = implode(' ', array_slice($sentences, 2));
        ?>
        <?= e($firstPart) ?><?php if ($restPart): ?> <span class="about-more"><?= e($restPart) ?></span><?php endif; ?>
      </p>
      <?php if ($restPart): ?>
      <input type="checkbox" id="about-toggle" class="about-toggle">
      <label for="about-toggle" class="about-toggle-label">
        <span class="label-more">Selengkapnya →</span>
        <span class="label-less">Tutup ←</span>
      </label>
      <?php endif; ?>
    </div>
    <div class="stat-cards">
      <div class="stat-card"><div class="stat-icon c1"><svg class="icon" viewBox="0 0 24 24"><path d="M4 7h16v11a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7Z"/><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2"/></svg></div><b><?= count($experiences) ?></b><span>Pengalaman</span></div>
      <div class="stat-card"><div class="stat-icon c2"><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="m8 10 3 3 5-6"/></svg></div><b><?= count($projects) ?></b><span>Proyek</span></div>
      <div class="stat-card"><div class="stat-icon c3"><svg class="icon" viewBox="0 0 24 24"><path d="M12 2 4 6v6c0 5 3.6 8 8 10 4.4-2 8-5 8-10V6l-8-4Z"/></svg></div><b><?= count($certificates) ?></b><span>Sertifikat</span></div>
      <div class="stat-card"><div class="stat-icon c4"><svg class="icon" viewBox="0 0 24 24"><path d="m8 6-6 6 6 6M16 6l6 6-6 6"/></svg></div><b><?= count($skills) ?></b><span>Keahlian</span></div>
    </div>
  </div>
</div></section>

<section id="services" class="reveal"><div class="wrap">
  <div class="section-eyebrow">What I Do</div>
  <div class="section-head"><h2>Practical skills for real systems</h2><p class="section-intro">Dari interface sampai infrastruktur, saya suka membuat sistem yang jelas, terukur, dan mudah dirawat.</p></div>
  <div class="service-grid">
    <article class="service-card"><div class="service-icon">WEB</div><h3>Web Development</h3><p>Website PHP, WordPress, HTML, CSS, JavaScript, dan MySQL untuk kebutuhan digital yang nyata.</p><span>PHP · JS · MySQL</span></article>
    <article class="service-card"><div class="service-icon">SUP</div><h3>Technical Support</h3><p>Troubleshooting, maintenance, dokumentasi, dan dukungan teknis agar pekerjaan tetap berjalan.</p><span>Support · QA · Docs</span></article>
    <article class="service-card"><div class="service-icon">LNX</div><h3>Linux &amp; Server</h3><p>Administrasi Debian, Ubuntu, Red Hat, SSH, Apache, Nginx, user, service, dan permission.</p><span>Linux · SSH · Nginx</span></article>
    <article class="service-card"><div class="service-icon">OPS</div><h3>Docker &amp; Infrastructure</h3><p>Multi-container application, MySQL, reverse proxy, dan environment yang konsisten.</p><span>Docker · Compose · Proxy</span></article>
  </div>
</div></section>

<section id="dashboard"><div class="wrap">
  <div class="dash-row">

    <div id="experience" class="dashboard-block">
      <div class="dash-head"><div><div class="section-eyebrow">Pengalaman</div><h3>Riwayat &amp; Pengalaman</h3></div></div>
      <div class="panel"><div class="timeline">
        <?php foreach ($experiences as $x): ?>
        <div class="timeline-item"><div class="timeline-dot"></div>
          <div class="timeline-top">
            <div class="timeline-title">
              <div class="experience-logo"><?php if (!empty($x['logo'])): ?><img src="<?= e($x['logo']) ?>" alt="Logo <?= e($x['company']) ?>"><?php else: ?><span><?= e(strtoupper(substr($x['company'], 0, 2))) ?></span><?php endif; ?></div>
              <h4><?= e($x['role']) ?></h4>
            </div>
            <span class="period"><?= e($x['period']) ?></span>
          </div>
          <div class="company"><?= e($x['company']) ?></div>
          <p><?= e($x['description']) ?></p>
        </div>
        <?php endforeach; ?>
        <?php if (!$experiences): ?><p style="color:var(--ink-500);font-size:13px;">Belum ada pengalaman.</p><?php endif; ?>
      </div></div>
    </div>

    <div id="skills" class="dashboard-block">
      <div class="dash-head"><div><div class="section-eyebrow">Keahlian</div><h3>Keahlian &amp; Tools</h3></div></div>
      <div class="panel"><div class="skill-tiles">
        <?php foreach ($skills as $s): ?>
        <div class="skill-tile">
          <div class="skill-tile-icon">
            <?php if (!empty($s['logo'])): ?><img src="<?= e($s['logo']) ?>" alt="<?= e($s['name']) ?>" style="width:100%;height:100%;object-fit:contain;display:block;">
            <?php else: ?><?= e(strtoupper(substr($s['name'],0,2))) ?>
            <?php endif; ?>
          </div>
          <div><b><?= e($s['name']) ?></b><span><?= e($s['category']) ?></span></div>
        </div>
        <?php endforeach; ?>
        <?php if (!$skills): ?><p style="color:var(--ink-500);font-size:13px;">Belum ada data keahlian.</p><?php endif; ?>
      </div></div>
    </div>

    <div id="projects" class="dashboard-block">
      <div class="dash-head"><div><div class="section-eyebrow">Proyek</div><h3>Proyek Pilihan</h3></div></div>
      <div class="panel"><div class="proj-list project-grid">
        <?php foreach ($projects as $p): ?>
        <article class="proj-item project-card reveal" data-project-title="<?= e($p['name']) ?>" data-project-description="<?= e($p['description']) ?>" data-project-details="<?= e($p['details'] ?? '') ?>" data-project-tags="<?= e($p['tags']) ?>" data-project-image="<?= e($p['image'] ?? '') ?>" data-project-url="<?= e($p['url'] ?? '') ?>" data-project-github="<?= e($p['github_url'] ?? '') ?>">
          <div class="proj-thumb"><?php if (!empty($p['image'])): ?><img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" loading="lazy" decoding="async"><?php endif; ?></div>
          <div class="project-card-body"><div class="p-name"><?= e($p['name']) ?></div><div class="p-desc"><?= e($p['description']) ?></div>
            <div class="p-tags"><?php foreach (array_slice(explode(',', $p['tags']), 0, 3) as $tag): if (trim($tag) === '') continue; ?><span><?= e(trim($tag)) ?></span><?php endforeach; ?></div>
          </div>
          <button class="project-open" type="button" aria-label="Lihat detail <?= e($p['name']) ?>">View Project <span>↗</span></button>
        </article>
        <?php endforeach; ?>
        <?php if (!$projects): ?><p style="color:var(--ink-500);font-size:13px;">Belum ada proyek.</p><?php endif; ?>
      </div></div>
    </div>

  </div>
</div></section>

<section id="certificates"><div class="wrap">
  <div class="section-eyebrow">Sertifikat</div>
  <div class="section-head certificate-heading"><div><h2>Bukti Belajar yang Tercatat</h2></div><?php if ($certificates): ?><label class="certificate-filter"><span>Filter</span><select id="certificate-filter"><option value="all">Semua issuer</option><?php foreach (array_unique(array_filter(array_map(function($cert){ return trim($cert['issuer']); }, $certificates))) as $issuer): ?><option value="<?= e(strtolower($issuer)) ?>"><?= e($issuer) ?></option><?php endforeach; ?></select></label><?php endif; ?></div>
  <?php if ($certificates): ?>
  <div class="cert-grid"><?php foreach ($certificates as $c): ?>
    <a class="cert-card" data-issuer="<?= e(strtolower($c['issuer'])) ?>" href="<?= e($c['url'] ?: '#') ?>" <?= $c['url'] ? 'target="_blank" rel="noopener"' : '' ?>>
      <div class="cert-thumb"><?php if (!empty($c['image'])): ?><img src="<?= e($c['image']) ?>" alt="<?= e($c['title']) ?>" loading="lazy" decoding="async"><?php else: ?><span class="cert-icon">SERTIFIKAT</span><?php endif; ?></div>
      <div class="cert-body"><h3><?= e($c['title']) ?></h3><div class="cert-issuer"><?= e($c['issuer']) ?></div><div class="cert-date"><?= e($c['issued_date']) ?></div></div>
    </a>
  <?php endforeach; ?></div>
  <?php else: ?><p style="color:var(--ink-500);">Belum ada sertifikat ditambahkan.</p><?php endif; ?>
</div></section>

<div class="project-modal" role="dialog" aria-modal="true" aria-labelledby="project-modal-title" hidden>
  <div class="project-modal-backdrop" data-modal-close></div>
  <div class="project-modal-panel">
    <button class="modal-close" type="button" data-modal-close aria-label="Tutup detail proyek">×</button>
    <div class="modal-media"><img id="project-modal-image" alt=""></div>
    <div class="modal-content"><div class="section-eyebrow">Project Detail</div><h2 id="project-modal-title"></h2><p id="project-modal-description"></p><p id="project-modal-details" class="modal-details"></p><div id="project-modal-tags" class="p-tags"></div><div class="modal-actions"><a id="project-modal-link" class="btn btn-primary" href="#" target="_blank" rel="noopener">Live Demo ↗</a><a id="project-modal-github" class="btn btn-ghost" href="#" target="_blank" rel="noopener">GitHub ↗</a></div></div>
  </div>
</div>

<section id="contact"><div class="wrap">
  <div class="section-eyebrow">Kontak</div>
  <div class="section-head"><h2>Mari Terhubung</h2></div>
  <div class="contact-panel">
    <div>
      <h2>Punya proyek web, IT, atau jaringan? Ceritakan idenya.</h2>
      <div class="hero-cta"><a class="btn btn-primary" href="mailto:<?= e($profile['email']) ?>">Kirim Email</a></div>
    </div>
    <div class="contact-list">
      <a href="mailto:<?= e($profile['email']) ?>"><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg><span class="ct-text"><span class="label">EMAIL</span><span class="val"><?= e($profile['email']) ?></span></span></a>
      <?php if ($location): ?><a href="#"><svg class="icon" viewBox="0 0 24 24"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.3"/></svg><span class="ct-text"><span class="label">LOKASI</span><span class="val"><?= e($location) ?></span></span></a><?php endif; ?>
      <?php if(!empty($profile['github'])): ?><a href="<?= e($profile['github']) ?>" target="_blank"><svg class="icon" viewBox="0 0 24 24"><path d="M9 19c-4 1.2-4-2-6-2m12 4v-3.2c0-.9.3-1.5.7-1.8-2.6-.3-5.3-1.3-5.3-5.8 0-1.3.5-2.3 1.2-3.1-.1-.3-.5-1.5.1-3.2 0 0 1-.3 3.3 1.2a11 11 0 0 1 6 0c2.3-1.5 3.3-1.2 3.3-1.2.6 1.7.2 2.9.1 3.2.8.8 1.2 1.9 1.2 3.1 0 4.5-2.7 5.5-5.4 5.8.4.4.8 1.1.8 2.2V21"/></svg><span class="ct-text"><span class="label">GITHUB</span><span class="val"><?= e($profile['github']) ?></span></span></a><?php endif; ?>
      <?php if(!empty($profile['linkedin'])): ?><a href="<?= e($profile['linkedin']) ?>" target="_blank"><svg class="icon" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M7.5 10.5v6M7.5 7.5v.01M12 16.5v-3.7c0-1.5 1-2.3 2.3-2.3 1.2 0 2.2.8 2.2 2.3v3.7"/></svg><span class="ct-text"><span class="label">LINKEDIN</span><span class="val"><?= e($profile['name']) ?></span></span></a><?php endif; ?>
    </div>
  </div>
</div></section>

</main>

<script>
(function(){
  var typing = document.querySelector('.typing-text');
  if (typing) {
    var words = JSON.parse(typing.getAttribute('data-typing') || '[]');
    var wordIndex = 0;
    var charIndex = words[0] ? words[0].length : 0;
    var deleting = true;
    function type(){
      if (!words.length) return;
      var word = words[wordIndex];
      typing.textContent = word.slice(0, charIndex);
      if (deleting) {
        charIndex--;
        if (charIndex < 0) { deleting = false; wordIndex = (wordIndex + 1) % words.length; charIndex = 0; }
      } else {
        charIndex++;
        if (charIndex > words[wordIndex].length) { deleting = true; charIndex = words[wordIndex].length; }
      }
      window.setTimeout(type, deleting ? 48 : 92);
    }
    window.setTimeout(type, 1200);
  }

  var revealItems = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function(entries, current){
      entries.forEach(function(entry){ if (entry.isIntersecting) { entry.target.classList.add('is-visible'); current.unobserve(entry.target); } });
    }, {threshold:.14});
    revealItems.forEach(function(item){ observer.observe(item); });
  } else { revealItems.forEach(function(item){ item.classList.add('is-visible'); }); }

  var modal = document.querySelector('.project-modal');
  var modalImage = document.getElementById('project-modal-image');
  var modalTitle = document.getElementById('project-modal-title');
  var modalDescription = document.getElementById('project-modal-description');
  var modalDetails = document.getElementById('project-modal-details');
  var modalTags = document.getElementById('project-modal-tags');
  var modalLink = document.getElementById('project-modal-link');
  var modalGithub = document.getElementById('project-modal-github');
  function closeModal(){ if (!modal) return; modal.hidden = true; document.body.classList.remove('modal-open'); }
  document.querySelectorAll('.project-open').forEach(function(button){
    button.addEventListener('click', function(){
      var card = button.closest('.project-card');
      modalTitle.textContent = card.dataset.projectTitle;
      modalDescription.textContent = card.dataset.projectDescription;
      modalDetails.textContent = card.dataset.projectDetails || '';
      modalDetails.hidden = !card.dataset.projectDetails;
      modalTags.innerHTML = card.dataset.projectTags.split(',').filter(Boolean).map(function(tag){ return '<span>' + tag.trim().replace(/[<>]/g, '') + '</span>'; }).join('');
      modalImage.src = card.dataset.projectImage || '';
      modalImage.alt = card.dataset.projectTitle;
      modalImage.parentElement.hidden = !card.dataset.projectImage;
      modalLink.hidden = !card.dataset.projectUrl;
      modalLink.href = card.dataset.projectUrl || '#';
      modalGithub.hidden = !card.dataset.projectGithub;
      modalGithub.href = card.dataset.projectGithub || '#';
      modal.hidden = false;
      document.body.classList.add('modal-open');
    });
  });
  if (modal) {
    modal.querySelectorAll('[data-modal-close]').forEach(function(item){ item.addEventListener('click', closeModal); });
    document.addEventListener('keydown', function(event){ if (event.key === 'Escape') closeModal(); });
  }

  var certificateFilter = document.getElementById('certificate-filter');
  if (certificateFilter) certificateFilter.addEventListener('change', function(){ document.querySelectorAll('.cert-card').forEach(function(card){ card.hidden = certificateFilter.value !== 'all' && card.dataset.issuer !== certificateFilter.value; }); });
})();

(function(){
  var sections = document.querySelectorAll('main section[id]');
  var links = document.querySelectorAll('nav.links a');
  if (!('IntersectionObserver' in window)) return;
  var navObserver = new IntersectionObserver(function(entries){ entries.forEach(function(entry){ if (entry.isIntersecting) links.forEach(function(link){ link.classList.toggle('active', link.getAttribute('href') === '#' + entry.target.id); }); }); }, {rootMargin:'-30% 0px -60%'});
  sections.forEach(function(section){ navObserver.observe(section); });
})();

(function(){
  var card = document.querySelector('.profile-card');
  if (!card) return;
  var front = card.querySelector('.profile-card-front');
  var back = card.querySelector('.profile-card-back');

  function resetCard(){
    card.classList.remove('is-flipped');
    card.setAttribute('aria-pressed', 'false');
    front.style.transform = 'none';
    back.style.transform = 'none';
    front.style.visibility = 'visible';
    front.style.opacity = '1';
    back.style.visibility = 'hidden';
    back.style.opacity = '0';
  }

  function toggleCard(){
    var flipped = card.classList.toggle('is-flipped');
    card.setAttribute('aria-pressed', flipped ? 'true' : 'false');
    front.style.transform = 'none';
    back.style.transform = 'none';
    front.style.visibility = flipped ? 'hidden' : 'visible';
    front.style.opacity = flipped ? '0' : '1';
    back.style.visibility = flipped ? 'visible' : 'hidden';
    back.style.opacity = flipped ? '1' : '0';
  }

  card.addEventListener('click', toggleCard);
  card.addEventListener('keydown', function(event){
    if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      toggleCard();
    }
  });
  card.addEventListener('mouseleave', resetCard);
})();

(function(){
  var video = document.querySelector('.bg-video');
  if (!video) return;

  video.muted = true;
  video.autoplay = true;
  video.loop = true;
  video.playsInline = true;

  function startVideo(){
    var promise = video.play();

    if (promise !== undefined) {
      promise.catch(function(){
        console.log('Video autoplay diblokir browser.');
      });
    }
  }

  if (video.readyState >= 2) {
    startVideo();
  } else {
    video.addEventListener('loadeddata', startVideo, {once:true});
    video.addEventListener('canplay', startVideo, {once:true});
  }
})();
</script>

<footer><div class="wrap footer-grid">
  <div class="footer-brand">
    <img class="brand-logo-image footer-logo-image" src="assets/img/logo pertofolio Erdi.png" alt="Logo <?= e($profile['name']) ?>">
    <div><b><?= e($profile['name']) ?></b><?php if ($tagline): ?><span><?= e($tagline) ?></span><?php endif; ?></div>
  </div>
  <div class="footer-contact">
    <a href="mailto:<?= e($profile['email']) ?>"><svg class="icon" viewBox="0 0 24 24" style="width:14px;height:14px;"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg><?= e($profile['email']) ?></a>
    <?php if ($location): ?><span style="display:flex;align-items:center;gap:6px;"><svg class="icon" viewBox="0 0 24 24" style="width:14px;height:14px;"><path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.3"/></svg><?= e($location) ?></span><?php endif; ?>
  </div>
  <div class="footer-social">
    <?php if(!empty($profile['github'])): ?><a href="<?= e($profile['github']) ?>" target="_blank" aria-label="GitHub"><svg class="icon" viewBox="0 0 24 24" style="width:15px;height:15px;"><path d="M9 19c-4 1.2-4-2-6-2m12 4v-3.2c0-.9.3-1.5.7-1.8-2.6-.3-5.3-1.3-5.3-5.8 0-1.3.5-2.3 1.2-3.1-.1-.3-.5-1.5.1-3.2 0 0 1-.3 3.3 1.2a11 11 0 0 1 6 0c2.3-1.5 3.3-1.2 3.3-1.2.6 1.7.2 2.9.1 3.2.8.8 1.2 1.9 1.2 3.1 0 4.5-2.7 5.5-5.4 5.8.4.4.8 1.1.8 2.2V21"/></svg></a><?php endif; ?>
    <?php if(!empty($profile['linkedin'])): ?><a href="<?= e($profile['linkedin']) ?>" target="_blank" aria-label="LinkedIn"><svg class="icon" viewBox="0 0 24 24" style="width:15px;height:15px;"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M7.5 10.5v6M7.5 7.5v.01M12 16.5v-3.7c0-1.5 1-2.3 2.3-2.3 1.2 0 2.2.8 2.2 2.3v3.7"/></svg></a><?php endif; ?>
    <?php if(!empty($profile['instagram'])): ?><a href="<?= e($profile['instagram']) ?>" target="_blank" aria-label="Instagram"><svg class="icon" viewBox="0 0 24 24" style="width:15px;height:15px;"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="3.5"/><path d="M17 7v.01"/></svg></a><?php endif; ?>
  </div>
  <div class="footer-copy">© <?= date('Y') ?> <?= e($profile['name']) ?>. Seluruh hak cipta dilindungi.</div>
</div></footer>

</body></html>
