<?php
// layouts/forbidden.php — inline render, no layout needed
http_response_code(403);
?><!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>403 Akses Ditolak</title>
<style>
body{font-family:Inter,sans-serif;display:flex;align-items:center;justify-content:center;min-height:100vh;background:#f8fafc;margin:0}
.box{text-align:center;padding:3rem;background:#fff;border-radius:16px;box-shadow:0 4px 24px rgba(0,0,0,.08)}
h1{font-size:5rem;margin:0;color:#f97316}
p{color:#64748b;margin:.5rem 0 2rem}
a{background:#f97316;color:#fff;padding:.6rem 1.5rem;border-radius:8px;text-decoration:none}
</style></head>
<body><div class="box">
  <h1>403</h1>
  <p>Anda tidak memiliki izin untuk mengakses halaman ini.</p>
  <a href="<?= BASE_URL ?>/dashboard">Kembali ke Dashboard</a>
</div></body>
</html>
