<?php $pageTitle = 'Edit Menu'; ?>

<div class="page-header">
  <h2>✏️ Edit Menu</h2>
  <a href="<?= BASE_URL ?>/menu" class="btn btn-outline">← Kembali</a>
</div>

<div class="card card-form">
  <form method="POST" action="<?= BASE_URL ?>/menu/edit/<?= $menu['id_menu'] ?>">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">

    <div class="form-group">
      <label for="nama_menu">Nama Menu <span class="required">*</span></label>
      <input type="text" id="nama_menu" name="nama_menu" class="form-control"
             value="<?= htmlspecialchars($menu['nama_menu']) ?>" required autofocus>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="harga">Harga (Rp) <span class="required">*</span></label>
        <input type="number" id="harga" name="harga" class="form-control"
               value="<?= (int)$menu['harga'] ?>" min="0" step="500" required>
      </div>
      <div class="form-group">
        <label for="status_menu">Status</label>
        <select id="status_menu" name="status_menu" class="form-control">
          <option value="tersedia" <?= $menu['status_menu'] === 'tersedia' ? 'selected' : '' ?>>✅ Tersedia</option>
          <option value="habis"    <?= $menu['status_menu'] === 'habis'    ? 'selected' : '' ?>>❌ Habis</option>
        </select>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
      <a href="<?= BASE_URL ?>/menu" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>
