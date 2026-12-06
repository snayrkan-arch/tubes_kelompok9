<?php
// ============================================================
// views/auth/login.php
// TIDAK menampilkan hint username/password di UI
// ============================================================
?>
<div class="auth-wrapper">
  <div class="auth-card">
    <div class="auth-brand-badge">W</div>
    <h1 class="auth-title"><?= APP_NAME ?></h1>
    <p class="auth-subtitle">Sistem Informasi Kasir &amp; Pemesanan<br>
      <small><?= APP_OWNER ?> · <?= APP_CITY ?></small>
    </p>

    <?php if (!empty($flash)): ?>
    <div class="alert alert-<?= htmlspecialchars($flash['type']) ?>">
      <?= htmlspecialchars($flash['msg']) ?>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= BASE_URL ?>/login" class="auth-form" autocomplete="off">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">

      <div class="form-group">
        <label for="username">Username</label>
        <input
          type="text"
          id="username"
          name="username"
          class="form-control"
          placeholder="Masukkan username"
          required
          autofocus
          autocomplete="username"
        >
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-group">
          <input
            type="password"
            id="password"
            name="password"
            class="form-control"
            placeholder="Masukkan password"
            required
            autocomplete="current-password"
          >
          <button type="button" class="input-addon" id="togglePwd" aria-label="Tampilkan password">
            Lihat
          </button>
        </div>
      </div>

      <button type="submit" class="btn btn-primary btn-full btn-lg">
        Masuk ke Sistem
      </button>
    </form>

    <p class="auth-footer">
      &copy; <?= date('Y') ?> <?= APP_NAME ?> · <?= APP_CITY ?>
    </p>
  </div>
</div>

<script>
document.getElementById('togglePwd').addEventListener('click', function() {
  const pwd = document.getElementById('password');
  const show = pwd.type === 'password';
  pwd.type = show ? 'text' : 'password';
  this.textContent = show ? 'Tutup' : 'Lihat';
});
</script>
