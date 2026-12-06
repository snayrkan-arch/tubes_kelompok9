<?php $pageTitle = 'Daftar Menu'; ?>

<div class="page-header">
  <h2>🍱 Daftar Menu</h2>
  <a href="<?= BASE_URL ?>/menu/tambah" class="btn btn-primary">➕ Tambah Menu</a>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table" id="menuTable">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Menu</th>
          <th>Harga</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($menus)): ?>
        <tr><td colspan="5" class="text-center text-muted">Belum ada menu. Tambahkan menu terlebih dahulu.</td></tr>
        <?php else: ?>
        <?php foreach ($menus as $i => $m): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><strong><?= htmlspecialchars($m['nama_menu']) ?></strong></td>
          <td>Rp <?= number_format($m['harga'], 0, ',', '.') ?></td>
          <td>
            <span class="badge <?= $m['status_menu'] === 'tersedia' ? 'badge-success' : 'badge-danger' ?>">
              <?= $m['status_menu'] === 'tersedia' ? '✅ Tersedia' : '❌ Habis' ?>
            </span>
          </td>
          <td class="action-cell">
            <!-- Toggle status -->
            <form method="POST" action="<?= BASE_URL ?>/menu/toggle/<?= $m['id_menu'] ?>" style="display:inline">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token ?? $_SESSION['csrf_token'] ?? '') ?>">
              <button type="submit" class="btn btn-xs <?= $m['status_menu'] === 'tersedia' ? 'btn-warning' : 'btn-success' ?>">
                <?= $m['status_menu'] === 'tersedia' ? '🚫 Habis' : '✅ Tersedia' ?>
              </button>
            </form>
            <a href="<?= BASE_URL ?>/menu/edit/<?= $m['id_menu'] ?>" class="btn btn-xs btn-outline">✏️ Edit</a>
            <form method="POST" action="<?= BASE_URL ?>/menu/hapus/<?= $m['id_menu'] ?>" style="display:inline"
                  onsubmit="return confirm('Hapus menu ini?')">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
              <button type="submit" class="btn btn-xs btn-danger">🗑️ Hapus</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
