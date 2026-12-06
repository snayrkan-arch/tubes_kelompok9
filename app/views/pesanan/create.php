<?php $pageTitle = 'Pesanan Baru'; ?>

<div class="page-header">
  <h2>➕ Pesanan Baru</h2>
  <a href="<?= BASE_URL ?>/pesanan" class="btn btn-outline">← Kembali</a>
</div>

<div class="order-layout">
  <!-- Kiri: form info pelanggan + metode -->
  <div class="card order-info">
    <h3 class="section-title">📝 Informasi Pesanan</h3>
    <form method="POST" action="<?= BASE_URL ?>/pesanan/baru" id="orderForm">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($token) ?>">

      <div class="form-group">
        <label for="nama_pelanggan">Nama Pelanggan <span class="required">*</span></label>
        <input type="text" id="nama_pelanggan" name="nama_pelanggan" class="form-control"
               placeholder="cth: Budi Santoso" required autofocus>
      </div>

      <div class="form-group">
        <label for="nomor_pelanggan">No. HP Pelanggan <small class="text-muted">(opsional)</small></label>
        <input type="tel" id="nomor_pelanggan" name="nomor_pelanggan" class="form-control"
               placeholder="cth: 0812…">
      </div>

      <div class="form-row">
        <div class="form-group">
          <label for="metode_pemesanan">Metode Pemesanan</label>
          <select id="metode_pemesanan" name="metode_pemesanan" class="form-control">
            <option value="langsung">🏪 Langsung</option>
            <option value="whatsapp">💬 WhatsApp</option>
            <option value="maxim">🛵 Maxim</option>
          </select>
        </div>
        <div class="form-group">
          <label for="jenis_pesanan">Jenis Pesanan</label>
          <select id="jenis_pesanan" name="jenis_pesanan" class="form-control">
            <option value="dine_in">🍽️ Dine In</option>
            <option value="take_away">📦 Take Away</option>
          </select>
        </div>
      </div>

      <!-- Grand total & submit (dipindah ke sini agar tersatu dengan form) -->
      <div class="grand-total-box">
        <div class="gt-label">Grand Total</div>
        <div class="gt-value" id="grandTotal">Rp 0</div>
      </div>
      <div class="item-count-note text-muted text-sm" id="itemNote">Belum ada menu dipilih.</div>

      <button type="submit" class="btn btn-primary btn-full mt-3" id="submitBtn" disabled>
        🛒 Buat Pesanan
      </button>
    </form>
  </div>

  <!-- Kanan: pilih menu -->
  <div class="card order-menu">
    <h3 class="section-title">🍱 Pilih Menu</h3>
    <div class="menu-search-wrap">
      <input type="text" id="menuSearch" class="form-control" placeholder="🔍 Cari nama menu…">
    </div>
    <div class="menu-grid" id="menuGrid">
      <?php if (empty($menus)): ?>
      <p class="text-muted text-center">Tidak ada menu tersedia.</p>
      <?php else: ?>
      <?php foreach ($menus as $i => $m): ?>
      <div class="menu-item-card" data-name="<?= strtolower(htmlspecialchars($m['nama_menu'])) ?>">
        <input type="hidden" name="id_menu[]"  value="<?= $m['id_menu'] ?>" form="orderForm">
        <div class="mic-name"><?= htmlspecialchars($m['nama_menu']) ?></div>
        <div class="mic-price">Rp <?= number_format($m['harga'], 0, ',', '.') ?></div>
        <div class="mic-qty-row">
          <button type="button" class="qty-btn qty-dec" data-idx="<?= $i ?>">−</button>
          <input type="number" name="jumlah[]" id="qty_<?= $i ?>"
                 class="qty-input" value="0" min="0" max="99"
                 data-price="<?= (float)$m['harga'] ?>"
                 data-idx="<?= $i ?>"
                 form="orderForm" readonly>
          <button type="button" class="qty-btn qty-inc" data-idx="<?= $i ?>">+</button>
        </div>
        <div class="mic-subtotal" id="sub_<?= $i ?>">Rp 0</div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
// ── Kalkulator Kasir ─────────────────────────────────────────
(function() {
  const inputs   = document.querySelectorAll('.qty-input');
  const grandEl  = document.getElementById('grandTotal');
  const noteEl   = document.getElementById('itemNote');
  const submitEl = document.getElementById('submitBtn');

  function fmt(n) {
    return 'Rp ' + n.toLocaleString('id-ID');
  }

  function recalc() {
    let total = 0, count = 0;
    inputs.forEach(inp => {
      const qty   = parseInt(inp.value) || 0;
      const price = parseFloat(inp.dataset.price) || 0;
      const sub   = qty * price;
      const idx   = inp.dataset.idx;
      document.getElementById('sub_' + idx).textContent = fmt(sub);
      total += sub;
      if (qty > 0) count++;
    });
    grandEl.textContent  = fmt(total);
    noteEl.textContent   = count > 0 ? count + ' menu dipilih' : 'Belum ada menu dipilih.';
    submitEl.disabled    = count === 0;
  }

  document.querySelectorAll('.qty-inc').forEach(btn => {
    btn.addEventListener('click', () => {
      const inp = document.getElementById('qty_' + btn.dataset.idx);
      inp.value = Math.min(99, (parseInt(inp.value) || 0) + 1);
      recalc();
    });
  });

  document.querySelectorAll('.qty-dec').forEach(btn => {
    btn.addEventListener('click', () => {
      const inp = document.getElementById('qty_' + btn.dataset.idx);
      inp.value = Math.max(0, (parseInt(inp.value) || 0) - 1);
      recalc();
    });
  });

  inputs.forEach(inp => inp.addEventListener('change', recalc));

  // Search filter
  document.getElementById('menuSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.menu-item-card').forEach(card => {
      card.style.display = card.dataset.name.includes(q) ? '' : 'none';
    });
  });
})();
</script>
