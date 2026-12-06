// ============================================================
// public/assets/js/app.js
// Global JS — Warung Bu Wawat
// ============================================================

(function () {
  'use strict';

  // ── Clock ──────────────────────────────────────────────────
  const clockEl = document.getElementById('clock');
  if (clockEl) {
    function updateClock() {
      const now = new Date();
      clockEl.textContent = now.toLocaleString('id-ID', {
        weekday: 'short', day: '2-digit', month: 'short',
        year: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit'
      });
    }
    updateClock();
    setInterval(updateClock, 1000);
  }

  // ── Sidebar toggle (mobile) ────────────────────────────────
  const toggleBtn = document.getElementById('sidebarToggle');
  const sidebar   = document.getElementById('sidebar');
  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('open');
    });
    // Close on outside click
    document.addEventListener('click', (e) => {
      if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
        sidebar.classList.remove('open');
      }
    });
  }

  // ── Auto-dismiss flash alerts ──────────────────────────────
  const flashAlert = document.getElementById('flashAlert');
  if (flashAlert) {
    setTimeout(() => {
      flashAlert.style.transition = 'opacity .4s';
      flashAlert.style.opacity = '0';
      setTimeout(() => flashAlert.remove(), 400);
    }, 4000);
  }

  // ── Confirm delete buttons ─────────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(btn => {
    btn.addEventListener('click', (e) => {
      if (!confirm(btn.dataset.confirm)) {
        e.preventDefault();
      }
    });
  });

  // ── Active nav highlight (desktop) ────────────────────────
  const path = window.location.pathname;
  document.querySelectorAll('.nav-item').forEach(a => {
    if (path.startsWith(new URL(a.href, location.origin).pathname)) {
      a.classList.add('active');
    }
  });

})();
