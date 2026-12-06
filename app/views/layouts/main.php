<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?><?= APP_NAME ?></title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<?php
$reqUri = strtok($_SERVER['REQUEST_URI'] ?? '', '?');
$isDashboard = str_ends_with($reqUri, '/dashboard') || str_ends_with($reqUri, '/public') || str_ends_with($reqUri, '/public/');
$isMenu      = str_contains($reqUri, '/menu');
$isPesananBaru = str_contains($reqUri, '/pesanan/baru');
$isPesanan   = str_contains($reqUri, '/pesanan') && !$isPesananBaru;
$isUsers     = str_contains($reqUri, '/users');
$namaUser    = $user['nama_user'] ?? 'Pengguna';
$roleUser    = $user['role'] ?? 'karyawan';
?>

<!-- ── Sidebar ───────────────────────────────────────────── -->
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <div class="brand-badge">W</div>
    <div>
      <span class="brand-name"><?= APP_NAME ?></span>
      <span class="brand-sub">Management System</span>
    </div>
  </div>

  <div class="sidebar-section-label">Menu Utama</div>

  <nav class="sidebar-nav">
    <a href="<?= BASE_URL ?>/dashboard" class="nav-item <?= $isDashboard ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
      Dashboard
    </a>
    <a href="<?= BASE_URL ?>/menu" class="nav-item <?= $isMenu ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 6h16M4 12h16M4 18h10"/><circle cx="19" cy="18" r="2"/></svg>
      Daftar Menu
    </a>
    <a href="<?= BASE_URL ?>/pesanan" class="nav-item <?= $isPesanan ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
      Pesanan
    </a>
    <a href="<?= BASE_URL ?>/pesanan/baru" class="nav-item <?= $isPesananBaru ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
      Buat Pesanan
    </a>
    <?php if ($roleUser === 'pemilik'): ?>
    <a href="<?= BASE_URL ?>/users" class="nav-item <?= $isUsers ? 'active' : '' ?>">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Kelola Akun
    </a>
    <?php endif; ?>
  </nav>

  <div class="sidebar-footer">
    <div class="user-info">
      <div class="user-avatar"><?= strtoupper(substr($namaUser, 0, 1)) ?></div>
      <div>
        <span class="user-name"><?= htmlspecialchars($namaUser) ?></span>
        <span class="user-role"><?= ucfirst(htmlspecialchars($roleUser)) ?></span>
      </div>
    </div>
    <a href="<?= BASE_URL ?>/logout" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      Keluar
    </a>
  </div>
</aside>

<!-- ── Main content ───────────────────────────────────────── -->
<main class="main-content">
  <header class="topbar">
    <div class="topbar-left">
      <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle Sidebar">☰</button>
      <div>
        <div class="topbar-eyebrow"><?= strtoupper(APP_NAME) ?></div>
        <div class="topbar-title"><?= isset($pageTitle) ? htmlspecialchars($pageTitle) : APP_NAME ?></div>
      </div>
    </div>
    <div class="topbar-time" id="clock"><?= date('d M Y') ?></div>
  </header>

  <div class="page-body">
    <?php if (!empty($flash)): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>" id="flashAlert">
      <?= htmlspecialchars($flash['msg']) ?>
      <button onclick="this.parentElement.remove()" class="alert-close">✕</button>
    </div>
    <?php endif; ?>

    <?= $content ?>
  </div>

  <footer class="app-footer">
    &copy; <?= date('Y') ?> <?= APP_NAME ?> · Sistem pencatatan pesanan dan pembayaran
  </footer>
</main>

<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>
