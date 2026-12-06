<?php
// views/dashboard/index.php
$pageTitle = 'Dashboard';

function formatRp(float $n): string {
    return 'Rp ' . number_format($n, 0, ',', '.');
}
?>

<div class="page-header">
  <div>
    <h2>Ringkasan hari ini</h2>
    <p class="page-desc">Pantau aktivitas pemesanan dan pembayaran warung.</p>
  </div>
  <a href="<?= BASE_URL ?>/pesanan/baru" class="btn btn-primary">
    + Buat Pesanan
  </a>
</div>

<!-- ── Stat cards ─────────────────────────────────────── -->
<div class="stats-grid">
  <div class="stat-card">
    <div class="stat-icon-box orange">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h6"/></svg>
    </div>
    <div class="stat-label">Pesanan hari ini</div>
    <div class="stat-val"><?= $stats['pesanan_hari_ini'] ?></div>
    <div class="stat-sub">Transaksi tercatat hari ini</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon-box green">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
    </div>
    <div class="stat-label">Penjualan hari ini</div>
    <div class="stat-val"><?= formatRp($stats['omzet_hari_ini']) ?></div>
    <div class="stat-sub">Total pembayaran lunas</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon-box yellow">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
    </div>
    <div class="stat-label">Belum dibayar</div>
    <div class="stat-val"><?= $stats['belum_dibayar'] ?? 0 ?></div>
    <div class="stat-sub">Perlu tindak lanjut</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon-box blue">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
    </div>
    <div class="stat-label">Menu tersedia</div>
    <div class="stat-val"><?= $stats['menu_tersedia'] ?></div>
    <div class="stat-sub">Item aktif pada daftar menu</div>
  </div>

  <?php if ($isPemilik && isset($stats['omzet_total'])): ?>
  <div class="stat-card">
    <div class="stat-icon-box purple">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
    </div>
    <div class="stat-label">Total Akumulasi Omzet</div>
    <div class="stat-val"><?= formatRp($stats['omzet_total']) ?></div>
    <div class="stat-sub">Akumulasi seluruh transaksi lunas</div>
  </div>

  <div class="stat-card">
    <div class="stat-icon-box gray">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
    </div>
    <div class="stat-label">Jumlah Karyawan</div>
    <div class="stat-val"><?= $stats['jumlah_karyawan'] ?></div>
    <div class="stat-sub">Akun kasir terdaftar</div>
  </div>
  <?php endif; ?>
</div>

<div class="dashboard-grid">
  <!-- ── Pesanan terbaru ────────────────────────────────── -->
  <div class="card">
    <div class="card-header">
      <div>
        <h3>Pesanan terbaru</h3>
        <p class="card-subtitle">Transaksi terbaru yang masuk ke sistem.</p>
      </div>
      <a href="<?= BASE_URL ?>/pesanan" class="card-link">Lihat semua →</a>
    </div>
    <div class="table-responsive">
      <table class="table">
        <thead>
          <tr>
            <th>No. Pesanan</th>
            <th>Pelanggan</th>
            <th>Waktu</th>
            <th>Metode</th>
            <th>Jenis</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentOrders)): ?>
          <tr><td colspan="7" class="text-center text-muted">Belum ada pesanan.</td></tr>
          <?php else: ?>
          <?php foreach ($recentOrders as $p): ?>
          <tr style="cursor:pointer" onclick="window.location='<?= BASE_URL ?>/pesanan/<?= $p['id_pesanan'] ?>/detail'">
            <td><strong>#<?= $p['id_pesanan'] ?></strong></td>
            <td><?= htmlspecialchars($p['nama_pelanggan']) ?></td>
            <td class="text-muted text-sm"><?= date('d/m/Y H:i', strtotime($p['tanggal_waktu'])) ?></td>
            <td><?= ucfirst($p['metode_pemesanan'] ?? 'langsung') ?></td>
            <td><?= ($p['jenis_pesanan'] ?? 'dine_in') === 'dine_in' ? 'Makan di Tempat' : 'Dibawa Pulang' ?></td>
            <td class="text-nowrap"><?= formatRp((float)($p['total_bayar'] ?? 0)) ?></td>
            <td>
              <?php if (($p['status_pembayaran'] ?? '') === 'lunas'): ?>
                <span class="badge badge-success">Lunas</span>
              <?php elseif ($p['status_pesanan'] === 'dibatalkan'): ?>
                <span class="badge badge-danger">Dibatalkan</span>
              <?php else: ?>
                <span class="badge badge-yellow">Belum Dibayar</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- ── Menu terlaris ─────────────────────────────────── -->
  <div class="card">
    <div class="card-header">
      <div>
        <h3>Menu terlaris</h3>
        <p class="card-subtitle">Paling banyak dipesan pelanggan.</p>
      </div>
    </div>
    <?php if (empty($topMenus)): ?>
    <p class="text-muted text-center p-4">Belum ada data penjualan.</p>
    <?php else: ?>
    <ul class="top-list">
      <?php foreach ($topMenus as $i => $m): ?>
      <li class="top-item">
        <span class="top-rank"><?= $i + 1 ?></span>
        <span class="top-name"><?= htmlspecialchars($m['nama_menu']) ?></span>
        <span class="top-qty"><?= $m['total_terjual'] ?> porsi</span>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </div>
</div>
