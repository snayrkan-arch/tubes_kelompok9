<?php $pageTitle = 'Tambah Akun Pengguna'; ?>

<div class="page-header">
  <h2>➕ Tambah Akun Pengguna</h2>
  <a href="<?= BASE_URL ?>/users" class="btn btn-outline">← Kembali</a>
</div>

<div class="card card-form">
  <form method="POST" action="<?= BASE_URL ?>/users/tambah" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">

    <div class="form-row">
      <div class="form-group">
        <label for="username">Username <span class="required">*</span></label>
        <input type="text" id="username" name="username" class="form-control"
               placeholder="cth: kasir2" required autofocus autocomplete="off">
      </div>
      <div class="form-group">
        <label for="role">Role <span class="required">*</span></label>
        <select id="role" name="role" class="form-control">
          <option value="karyawan">👤 Karyawan</option>
          <option value="pemilik">👑 Pemilik</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label for="nama_user">Nama Lengkap <span class="required">*</span></label>
      <input type="text" id="nama_user" name="nama_user" class="form-control"
             placeholder="cth: Dewi Rahayu" required>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="no_telepon">No. Telepon <span class="required">*</span></label>
        <input type="tel" id="no_telepon" name="no_telepon" class="form-control"
               placeholder="cth: 08123456789" required>
      </div>
      <div class="form-group">
        <label for="password">Password <span class="required">*</span> <small class="text-muted">(min. 6 karakter)</small></label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="••••••••" required minlength="6" autocomplete="new-password">
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">💾 Simpan Akun</button>
      <a href="<?= BASE_URL ?>/users" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>
