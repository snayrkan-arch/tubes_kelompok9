<?php $pageTitle = 'Detail Pesanan #' . $pesanan['id_pesanan']; ?>

<div class="page-header">
  <h2>📋 Detail Pesanan #<?= $pesanan['id_pesanan'] ?></h2>
  <div class="btn-group">
    <a href="<?= BASE_URL ?>/pesanan" class="btn btn-outline">← Kembali</a>
    <?php if (($pesanan['pembayaran']['status_pembayaran'] ?? '') === 'lunas'): ?>
    <a href="<?= BASE_URL ?>/pesanan/<?= $pesanan['id_pesanan'] ?>/struk" class="btn btn-orange">🖨️ Cetak Struk</a>
    <?php endif; ?>
  </div>
</div>

<div class="detail-layout">
  <!-- Kiri: info pesanan -->
  <div class="card">
    <h3 class="section-title">📄 Informasi Pesanan</h3>
    <table class="info-table">
      <tr><th>ID Pesanan</th>   <td>#<?= $pesanan['id_pesanan'] ?></td></tr>
      <tr><th>Pelanggan</th>    <td><?= htmlspecialchars($pesanan['nama_pelanggan']) ?></td></tr>
      <tr><th>No. HP</th>       <td><?= htmlspecialchars($pesanan['nomor_pelanggan'] ?? '-') ?></td></tr>
      <tr><th>Kasir</th>        <td><?= htmlspecialchars($pesanan['nama_user'] ?? '-') ?></td></tr>
      <tr><th>Waktu</th>        <td><?= date('d M Y, H:i', strtotime($pesanan['tanggal_waktu'])) ?></td></tr>
      <tr><th>Metode Pesan</th> <td><?= ucfirst($pesanan['metode_pemesanan']) ?></td></tr>
      <tr><th>Jenis</th>        <td><?= $pesanan['jenis_pesanan'] === 'dine_in' ? '🍽️ Dine In' : '📦 Take Away' ?></td></tr>
      <tr><th>Status</th>
        <td><span class="badge status-<?= $pesanan['status_pesanan'] ?>"><?= ucfirst($pesanan['status_pesanan']) ?></span></td>
      </tr>
    </table>

    <!-- Update status -->
    <?php if ($pesanan['status_pesanan'] !== 'selesai' && $pesanan['status_pesanan'] !== 'dibatalkan'): ?>
    <hr>
    <form method="POST" action="<?= BASE_URL ?>/pesanan/<?= $pesanan['id_pesanan'] ?>/status">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
      <div class="form-row align-end">
        <div class="form-group mb-0">
          <label>Ubah Status Pesanan</label>
          <select name="status_pesanan" class="form-control">
            <?php foreach (['menunggu','diproses','selesai','dibatalkan'] as $s): ?>
            <option value="<?= $s ?>" <?= $pesanan['status_pesanan'] === $s ? 'selected' : '' ?>>
              <?= ucfirst($s) ?>
            </option>
            <?php endforeach; ?>
          </select>
        </div>
        <button type="submit" class="btn btn-primary">Perbarui</button>
      </div>
    </form>
    <?php endif; ?>
  </div>

  <!-- Kanan: item + pembayaran -->
  <div>
    <div class="card mb-4">
      <h3 class="section-title">🍱 Item Pesanan</h3>
      <table class="table">
        <thead>
          <tr><th>Menu</th><th>Harga</th><th>Jml</th><th>Subtotal</th></tr>
        </thead>
        <tbody>
          <?php $grand = 0; ?>
          <?php foreach ($pesanan['items'] as $item): ?>
          <?php $grand += $item['subtotal']; ?>
          <tr>
            <td><?= htmlspecialchars($item['nama_menu']) ?></td>
            <td>Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
            <td><?= $item['jumlah'] ?>x</td>
            <td><strong>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></strong></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr class="grand-row">
            <td colspan="3"><strong>GRAND TOTAL</strong></td>
            <td><strong>Rp <?= number_format($grand, 0, ',', '.') ?></strong></td>
          </tr>
        </tfoot>
      </table>
    </div>

    <div class="card">
      <h3 class="section-title">💳 Pembayaran</h3>
      <?php $pay = $pesanan['pembayaran']; ?>
      <?php if ($pay): ?>
      <table class="info-table">
        <tr><th>Metode</th>  <td><?= ucfirst($pay['metode_pembayaran']) ?></td></tr>
        <tr><th>Total</th>   <td>Rp <?= number_format($pay['total_bayar'], 0, ',', '.') ?></td></tr>
        <tr><th>Status</th>
          <td><span class="badge <?= $pay['status_pembayaran'] === 'lunas' ? 'badge-success' : 'badge-danger' ?>">
            <?= $pay['status_pembayaran'] === 'lunas' ? '✅ Lunas' : '⏳ Belum Lunas' ?>
          </span></td>
        </tr>
        <?php if ($pay['waktu_pembayaran']): ?>
        <tr><th>Waktu Lunas</th><td><?= date('d M Y, H:i', strtotime($pay['waktu_pembayaran'])) ?></td></tr>
        <?php endif; ?>
      </table>
      <?php if ($pay['status_pembayaran'] === 'belum_lunas' && $pesanan['status_pesanan'] !== 'dibatalkan'): ?>
      <div class="mt-3">
        <a href="<?= BASE_URL ?>/pembayaran/<?= $pesanan['id_pesanan'] ?>" class="btn btn-success btn-full">
          💳 Proses Pembayaran
        </a>
      </div>
      <?php endif; ?>
      <?php else: ?>
      <p class="text-muted">Belum ada data pembayaran.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
