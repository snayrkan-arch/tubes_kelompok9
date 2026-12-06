<?php $pageTitle = 'Tambah Menu'; ?>

<div class="page-header">
  <h2>➕ Tambah Menu Baru</h2>
  <a href="<?= BASE_URL ?>/menu" class="btn btn-outline">← Kembali</a>
</div>

<div class="card card-form">
  <form method="POST" action="<?= BASE_URL ?>/menu/tambah">
    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">

    <div class="form-group">
      <label for="nama_menu">Nama Menu <span class="required">*</span></label>
      <input type="text" id="nama_menu" name="nama_menu" class="form-control"
             placeholder="cth: Ayam Geprek Paket Nasi dan Es Teh" required autofocus>
    </div>

    <div class="form-row">
      <div class="form-group">
        <label for="harga">Harga (Rp) <span class="required">*</span></label>
        <input type="number" id="harga" name="harga" class="form-control"
               placeholder="cth: 16000" min="0" step="500" required>
      </div>
      <div class="form-group">
        <label for="status_menu">Status</label>
        <select id="status_menu" name="status_menu" class="form-control">
          <option value="tersedia">✅ Tersedia</option>
          <option value="habis">❌ Habis</option>
        </select>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">💾 Simpan Menu</button>
      <a href="<?= BASE_URL ?>/menu" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>
