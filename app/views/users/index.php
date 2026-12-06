<?php $pageTitle = 'Kelola Akun Pengguna'; ?>

<div class="page-header">
  <h2>👥 Kelola Akun Pengguna</h2>
  <a href="<?= BASE_URL ?>/users/tambah" class="btn btn-primary">➕ Tambah Akun</a>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>No</th>
          <th>Username</th>
          <th>Nama Lengkap</th>
          <th>No. Telepon</th>
          <th>Role</th>
          <th>Terdaftar</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($users)): ?>
        <tr><td colspan="7" class="text-center text-muted">Tidak ada data pengguna.</td></tr>
        <?php else: ?>
        <?php foreach ($users as $i => $u): ?>
        <tr>
          <td><?= $i + 1 ?></td>
          <td><code><?= htmlspecialchars($u['username']) ?></code></td>
          <td><?= htmlspecialchars($u['nama_user']) ?></td>
          <td><?= htmlspecialchars($u['no_telepon']) ?></td>
          <td>
            <span class="badge <?= $u['role'] === 'pemilik' ? 'badge-purple' : 'badge-blue' ?>">
              <?= $u['role'] === 'pemilik' ? '👑 Pemilik' : '👤 Karyawan' ?>
            </span>
          </td>
          <td class="text-sm text-muted"><?= date('d/m/Y', strtotime($u['tanggal_daftar'])) ?></td>
          <td class="action-cell">
            <a href="<?= BASE_URL ?>/users/edit/<?= $u['id_user'] ?>" class="btn btn-xs btn-outline">✏️ Edit</a>
            <?php if ((int)$u['id_user'] !== (int)$user['id_user']): ?>
            <form method="POST" action="<?= BASE_URL ?>/users/hapus/<?= $u['id_user'] ?>" style="display:inline"
                  onsubmit="return confirm('Hapus akun ini? Tindakan ini tidak dapat dibatalkan.')">
              <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '') ?>">
              <button type="submit" class="btn btn-xs btn-danger">🗑️ Hapus</button>
            </form>
            <?php else: ?>
            <span class="badge badge-gray text-xs">Akun Aktif</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
