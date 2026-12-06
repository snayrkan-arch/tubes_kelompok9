<?php $pageTitle = 'Edit Akun Pengguna'; ?>

<div class="page-header">
  <h2>✏️ Edit Akun Pengguna</h2>
  <a href="<?= BASE_URL ?>/users" class="btn btn-outline">← Kembali</a>
</div>

<div class="card card-form">
  <form method="POST" action="<?= BASE_URL ?>/users/edit/<?= $editUser['id_user'] ?>" autocomplete="off">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">

    <div class="form-row">
      <div class="form-group">
        <label for="username">Username <span class="required">*</span></label>
        <input type="text" id="username" name="username" class="form-control"
               value="<?= htmlspecialchars($editUser['username']) ?>" required autofocus>
      </div>
      <div class="form-group">
        <label for="role">Role <span class="required">*</span></label>
        <select id="role" name="role" class="form-control">
          <option value="karyawan" <?= $editUser['role'] === 'karyawan' ? 'selected' : '' ?>>👤 Karyawan</option>
          <option value="pemilik"  <?= $editUser['role'] === 'pemilik'  ? 'selected' : '' ?>>👑 Pemilik</option>
        </select>
      </div>
    </div>

    <div class="form-group">
      <label for="nama_user">Nama Lengkap <span class="required">*</span></label>
      <input type="text" id="nama_user" name="nama_user" class="form-control"
             value="<?= htmlspecialchars($editUser['nama_user']) ?>" required>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="no_telepon">No. Telepon <span class="required">*</span></label>
        <input type="tel" id="no_telepon" name="no_telepon" class="form-control"
               value="<?= htmlspecialchars($editUser['no_telepon']) ?>" required>
      </div>
      <div class="form-group">
        <label for="password">Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
        <input type="password" id="password" name="password" class="form-control"
               placeholder="••••••••" minlength="6" autocomplete="new-password">
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
      <a href="<?= BASE_URL ?>/users" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>
