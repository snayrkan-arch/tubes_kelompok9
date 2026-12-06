<?php
// views/pesanan/struk.php — Cetak 2 Rangkap (layout: print)
$pageTitle = 'Struk Pesanan #' . $pesanan['id_pesanan'];
$pay   = $pesanan['pembayaran'];
$grand = array_sum(array_column($pesanan['items'], 'subtotal'));

function struktanggal(string $dt): string {
    return date('d/m/Y H:i', strtotime($dt));
}
function rpFmt(float $n): string {
    return 'Rp ' . number_format($n, 0, ',', '.');
}
?>
<style>
  /* ── Struk styles (print-safe) ─────────── */
  .struk-wrapper {
    display: flex;
    gap: 0;
    justify-content: center;
    font-family: 'Courier New', Courier, monospace;
    font-size: 12px;
  }
  .struk {
    width: 280px;
    padding: 12px 10px;
    border: 1px dashed #333;
    box-sizing: border-box;
  }
  .struk + .struk {
    border-left: none;
  }
  .struk-header { text-align: center; margin-bottom: 8px; }
  .struk-header h1 { font-size: 14px; font-weight: bold; margin: 0; letter-spacing: 1px; }
  .struk-header p  { margin: 2px 0; font-size: 11px; }
  .struk-copy-label {
    text-align: center;
    font-weight: bold;
    font-size: 10px;
    border: 1px solid #333;
    padding: 2px 6px;
    margin: 4px auto;
    display: inline-block;
    width: 100%;
    box-sizing: border-box;
  }
  .struk-divider { border-top: 1px dashed #555; margin: 6px 0; }
  .struk-row { display: flex; justify-content: space-between; margin: 2px 0; }
  .struk-row .label { flex: 1; }
  .struk-row .value { text-align: right; white-space: nowrap; }
  .struk-items { width: 100%; border-collapse: collapse; margin: 4px 0; }
  .struk-items td { padding: 2px 0; vertical-align: top; }
  .struk-items .td-qty { width: 25px; }
  .struk-items .td-price { text-align: right; white-space: nowrap; }
  .struk-total { font-weight: bold; font-size: 13px; }
  .struk-footer { text-align: center; margin-top: 8px; font-size: 10px; }

  /* Print */
  @media print {
    body { background: #fff !important; }
    .no-print { display: none !important; }
    .struk-wrapper { page-break-inside: avoid; }
    .struk { border: 1px dashed #000; }
  }
  @media screen {
    body { background: #e5e7eb; padding: 20px; }
    .struk-wrapper { background: #fff; padding: 20px; border-radius: 8px;
                     box-shadow: 0 4px 16px rgba(0,0,0,.12); display: inline-flex; }
    .print-actions { text-align: center; margin-bottom: 16px; }
    .print-actions button, .print-actions a {
      margin: 0 6px; padding: 8px 20px; border-radius: 6px;
      cursor: pointer; font-size: 14px; text-decoration: none; display: inline-block; }
    .btn-p { background: #f97316; color: #fff; border: none; }
    .btn-b { background: #e2e8f0; color: #374151; border: 1px solid #cbd5e1; }
  }
</style>

<div class="no-print print-actions">
  <button class="btn-p" onclick="window.print()">🖨️ Cetak Struk</button>
  <a class="btn-b" href="<?= BASE_URL ?>/pesanan/<?= $pesanan['id_pesanan'] ?>/detail">← Kembali</a>
</div>

<div class="struk-wrapper">
  <?php foreach (['SALINAN 1: PELANGGAN', 'SALINAN 2: DAPUR & ARSIP WARUNG'] as $copyLabel): ?>
  <div class="struk">
    <!-- Header -->
    <div class="struk-header">
      <h1><?= APP_NAME ?></h1>
      <p><?= APP_OWNER ?> · <?= APP_CITY ?></p>
      <p>Sistem Kasir & Pemesanan</p>
    </div>

    <div class="struk-copy-label"><?= $copyLabel ?></div>
    <div class="struk-divider"></div>

    <!-- Info transaksi -->
    <div class="struk-row"><span class="label">No. Order</span><span class="value">#<?= $pesanan['id_pesanan'] ?></span></div>
    <div class="struk-row"><span class="label">Kasir</span><span class="value"><?= htmlspecialchars($pesanan['nama_user'] ?? '-') ?></span></div>
    <div class="struk-row"><span class="label">Waktu</span><span class="value"><?= struktanggal($pesanan['tanggal_waktu']) ?></span></div>
    <div class="struk-row"><span class="label">Pelanggan</span><span class="value"><?= htmlspecialchars($pesanan['nama_pelanggan']) ?></span></div>
    <?php if ($pesanan['nomor_pelanggan']): ?>
    <div class="struk-row"><span class="label">No. HP</span><span class="value"><?= htmlspecialchars($pesanan['nomor_pelanggan']) ?></span></div>
    <?php endif; ?>
    <div class="struk-row">
      <span class="label">Jenis</span>
      <span class="value"><?= $pesanan['jenis_pesanan'] === 'dine_in' ? 'Dine In' : 'Take Away' ?></span>
    </div>
    <div class="struk-row">
      <span class="label">Via</span>
      <span class="value"><?= ucfirst($pesanan['metode_pemesanan']) ?></span>
    </div>

    <div class="struk-divider"></div>

    <!-- Items -->
    <table class="struk-items">
      <tbody>
        <?php foreach ($pesanan['items'] as $item): ?>
        <tr>
          <td class="td-qty"><?= $item['jumlah'] ?>x</td>
          <td><?= htmlspecialchars($item['nama_menu']) ?></td>
          <td class="td-price"><?= rpFmt((float)$item['subtotal']) ?></td>
        </tr>
        <tr>
          <td></td>
          <td colspan="2" style="color:#555;font-size:10px">
            @<?= rpFmt((float)$item['harga_satuan']) ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="struk-divider"></div>

    <div class="struk-row struk-total">
      <span class="label">TOTAL</span>
      <span class="value"><?= rpFmt($grand) ?></span>
    </div>
    <?php if ($pay): ?>
    <div class="struk-row">
      <span class="label">Metode</span>
      <span class="value"><?= strtoupper($pay['metode_pembayaran']) ?></span>
    </div>
    <div class="struk-row">
      <span class="label">Status</span>
      <span class="value"><?= $pay['status_pembayaran'] === 'lunas' ? 'LUNAS' : 'BELUM LUNAS' ?></span>
    </div>
    <?php if ($pay['waktu_pembayaran']): ?>
    <div class="struk-row">
      <span class="label">Bayar</span>
      <span class="value"><?= struktanggal($pay['waktu_pembayaran']) ?></span>
    </div>
    <?php endif; ?>
    <?php endif; ?>

    <div class="struk-divider"></div>
    <div class="struk-footer">
      <p>Terima kasih telah berkunjung!</p>
      <p>Semoga makanannya enak 😊</p>
      <p><?= APP_NAME ?> · <?= APP_CITY ?></p>
    </div>
  </div>
  <?php endforeach; ?>
</div>
