<?php $pageTitle = 'Daftar Pesanan'; ?>

<div class="page-header">
  <h2>📋 Daftar Pesanan</h2>
  <a href="<?= BASE_URL ?>/pesanan/baru" class="btn btn-primary">➕ Pesanan Baru</a>
</div>

<!-- Filter bar -->
<div class="card filter-bar">
  <form method="GET" action="<?= BASE_URL ?>/pesanan" class="filter-form">
    <div class="form-group mb-0">
      <label>Filter Status</label>
      <select name="status" class="form-control form-control-sm" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        <?php foreach (['menunggu','diproses','selesai','dibatalkan'] as $s): ?>
        <option value="<?= $s ?>" <?= ($filters['status'] ?? '') === $s ? 'selected' : '' ?>>
          <?= ucfirst($s) ?>
        </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group mb-0">
      <label>Tanggal</label>
      <input type="date" name="tanggal" class="form-control form-control-sm"
             value="<?= htmlspecialchars($filters['tanggal'] ?? '') ?>"
             onchange="this.form.submit()">
    </div>
    <?php if (!empty($filters['status']) || !empty($filters['tanggal'])): ?>
    <a href="<?= BASE_URL ?>/pesanan" class="btn btn-sm btn-outline">✕ Reset</a>
    <?php endif; ?>
  </form>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Pelanggan</th>
          <th>Kasir</th>
          <th>Metode</th>
          <th>Jenis</th>
          <th>Total</th>
          <th>Status Pesanan</th>
          <th>Pembayaran</th>
          <th>Waktu</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($pesanan)): ?>
        <tr><td colspan="10" class="text-center text-muted">Tidak ada data pesanan.</td></tr>
        <?php else: ?>
        <?php foreach ($pesanan as $p): ?>
        <tr>
          <td><strong>#<?= $p['id_pesanan'] ?></strong></td>
          <td><?= htmlspecialchars($p['nama_pelanggan']) ?></td>
          <td class="text-sm text-muted"><?= htmlspecialchars($p['nama_user'] ?? '-') ?></td>
          <td>
            <?php $icons = ['langsung'=>'🏪','whatsapp'=>'💬','maxim'=>'🛵']; ?>
            <span class="badge badge-blue">
              <?= $icons[$p['metode_pemesanan']] ?? '' ?> <?= ucfirst($p['metode_pemesanan']) ?>
            </span>
          </td>
          <td>
            <span class="badge <?= $p['jenis_pesanan'] === 'dine_in' ? 'badge-green' : 'badge-orange' ?>">
              <?= $p['jenis_pesanan'] === 'dine_in' ? '🍽️ Dine In' : '📦 Take Away' ?>
            </span>
          </td>
          <td>Rp <?= number_format((float)($p['total_bayar'] ?? 0), 0, ',', '.') ?></td>
          <td>
            <span class="badge status-<?= $p['status_pesanan'] ?>">
              <?= ucfirst($p['status_pesanan']) ?>
            </span>
          </td>
          <td>
            <span class="badge <?= ($p['status_pembayaran'] ?? '') === 'lunas' ? 'badge-success' : 'badge-danger' ?>">
              <?= ($p['status_pembayaran'] ?? '') === 'lunas' ? '✅ Lunas' : '⏳ Belum Lunas' ?>
            </span>
          </td>
          <td class="text-sm text-muted"><?= date('d/m/Y H:i', strtotime($p['tanggal_waktu'])) ?></td>
          <td class="action-cell">
            <a href="<?= BASE_URL ?>/pesanan/<?= $p['id_pesanan'] ?>/detail" class="btn btn-xs btn-outline">Detail</a>
            <?php if (($p['status_pembayaran'] ?? '') !== 'lunas' && $p['status_pesanan'] !== 'dibatalkan'): ?>
            <a href="<?= BASE_URL ?>/pembayaran/<?= $p['id_pesanan'] ?>" class="btn btn-xs btn-success">💳 Bayar</a>
            <?php endif; ?>
            <?php if ($p['status_pesanan'] === 'selesai'): ?>
            <a href="<?= BASE_URL ?>/pesanan/<?= $p['id_pesanan'] ?>/struk" class="btn btn-xs btn-orange">🖨️</a>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
