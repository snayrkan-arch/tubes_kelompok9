<?php
// views/pembayaran/proses.php
$pageTitle = 'Proses Pembayaran #' . $pesanan['id_pesanan'];
$grand = array_sum(array_column($pesanan['items'], 'subtotal'));
?>

<div class="page-header">
  <h2>💳 Proses Pembayaran</h2>
  <a href="<?= BASE_URL ?>/pesanan/<?= $pesanan['id_pesanan'] ?>/detail" class="btn btn-outline">← Kembali</a>
</div>

<div class="payment-layout">
  <!-- Ringkasan pesanan -->
  <div class="card">
    <h3 class="section-title">📋 Ringkasan Pesanan #<?= $pesanan['id_pesanan'] ?></h3>
    <div class="struk-mini">
      <div class="struk-row-m">
        <span>Pelanggan</span><strong><?= htmlspecialchars($pesanan['nama_pelanggan']) ?></strong>
      </div>
      <div class="struk-row-m">
        <span>Jenis</span>
        <strong><?= $pesanan['jenis_pesanan'] === 'dine_in' ? '🍽️ Dine In' : '📦 Take Away' ?></strong>
      </div>
      <hr>
      <?php foreach ($pesanan['items'] as $item): ?>
      <div class="struk-row-m">
        <span><?= $item['jumlah'] ?>× <?= htmlspecialchars($item['nama_menu']) ?></span>
        <span>Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></span>
      </div>
      <?php endforeach; ?>
      <hr>
      <div class="struk-row-m grand-row-m">
        <strong>GRAND TOTAL</strong>
        <strong>Rp <?= number_format($grand, 0, ',', '.') ?></strong>
      </div>
    </div>
  </div>

  <!-- Form pembayaran -->
  <div class="card card-form">
    <h3 class="section-title">💰 Pilih Metode Pembayaran</h3>
    <form method="POST" action="<?= BASE_URL ?>/pembayaran/<?= $pesanan['id_pesanan'] ?>/proses" id="payForm">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">
      <input type="hidden" id="grandVal" value="<?= $grand ?>">

      <!-- Metode -->
      <div class="payment-method-group">
        <label class="pay-opt">
          <input type="radio" name="metode_pembayaran" value="tunai" checked>
          <span class="pay-opt-label">💵 Tunai</span>
        </label>
        <label class="pay-opt">
          <input type="radio" name="metode_pembayaran" value="qris">
          <span class="pay-opt-label">📱 QRIS</span>
        </label>
      </div>

      <!-- Kalkulator kembalian (hanya tunai) -->
      <div id="cashSection">
        <div class="form-group mt-3">
          <label for="uangBayar">Uang Diterima (Rp)</label>
          <input type="number" id="uangBayar" class="form-control form-control-lg"
                 placeholder="Masukkan nominal uang" min="0" step="1000">
        </div>

        <!-- Nominal cepat -->
        <div class="quick-cash">
          <?php foreach ([5000,10000,20000,50000,100000] as $nom): ?>
          <button type="button" class="btn btn-sm btn-outline quick-btn"
                  data-val="<?= $nom ?>">
            <?= number_format($nom, 0, ',', '.') ?>
          </button>
          <?php endforeach; ?>
          <button type="button" class="btn btn-sm btn-outline quick-btn" data-val="<?= $grand ?>"
                  style="color: #16a34a; border-color:#16a34a">Pas</button>
        </div>

        <div class="kembalian-box" id="kembalianBox" style="display:none">
          <span class="km-label">Kembalian</span>
          <span class="km-val" id="kembalianVal">Rp 0</span>
        </div>
        <div class="text-danger text-sm" id="kurangMsg" style="display:none">
          ⚠️ Uang yang diterima kurang!
        </div>
      </div>

      <div id="qrisSection" style="display:none">
        <div class="qris-info">
          <p>📱 Silakan tunjukkan kode QRIS kepada pelanggan untuk melakukan pembayaran.</p>
          <p class="qris-total">Total: <strong>Rp <?= number_format($grand, 0, ',', '.') ?></strong></p>
        </div>
      </div>

      <button type="submit" class="btn btn-success btn-full btn-lg mt-4" id="payBtn">
        ✅ Konfirmasi Pembayaran Lunas
      </button>
    </form>
  </div>
</div>

<script>
(function(){
  const grand      = parseFloat(document.getElementById('grandVal').value) || 0;
  const uangInp    = document.getElementById('uangBayar');
  const kmBox      = document.getElementById('kembalianBox');
  const kmVal      = document.getElementById('kembalianVal');
  const kurangMsg  = document.getElementById('kurangMsg');
  const payBtn     = document.getElementById('payBtn');
  const cashSec    = document.getElementById('cashSection');
  const qrisSec    = document.getElementById('qrisSection');

  function fmt(n){ return 'Rp ' + n.toLocaleString('id-ID'); }

  function calcChange() {
    const bayar = parseFloat(uangInp.value) || 0;
    if (!uangInp.value) { kmBox.style.display='none'; kurangMsg.style.display='none'; return; }
    if (bayar >= grand) {
      kmBox.style.display = 'flex';
      kmVal.textContent   = fmt(bayar - grand);
      kurangMsg.style.display = 'none';
      payBtn.disabled = false;
    } else {
      kmBox.style.display = 'none';
      kurangMsg.style.display = 'block';
      payBtn.disabled = true;
    }
  }

  uangInp.addEventListener('input', calcChange);

  document.querySelectorAll('.quick-btn').forEach(btn => {
    btn.addEventListener('click', () => {
      uangInp.value = btn.dataset.val;
      calcChange();
    });
  });

  document.querySelectorAll('input[name="metode_pembayaran"]').forEach(r => {
    r.addEventListener('change', () => {
      const isCash = r.value === 'tunai';
      cashSec.style.display = isCash ? '' : 'none';
      qrisSec.style.display = isCash ? 'none' : '';
      if (!isCash) {
        payBtn.disabled = false;
        kmBox.style.display = 'none';
      } else {
        calcChange();
      }
    });
  });

  // Validasi submit (tunai: harus ada uang cukup)
  document.getElementById('payForm').addEventListener('submit', function(e) {
    const isCash = document.querySelector('input[name="metode_pembayaran"]:checked').value === 'tunai';
    if (isCash) {
      const bayar = parseFloat(uangInp.value) || 0;
      if (bayar < grand) {
        e.preventDefault();
        uangInp.focus();
      }
    }
  });
})();
</script>
