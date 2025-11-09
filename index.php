<?php
$title = "Portal Keamanan Data Wahyu";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= htmlspecialchars($title) ?></title>
  <link rel="stylesheet" href="assets/css/style.css" />
  <style>
    /* sedikit style khusus footer nama agar rapi */
    .team-list {
      margin-top: 10px;
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
      justify-content: center;
    }
    .team-member {
      background: rgba(255,255,255,0.02);
      border: 1px solid rgba(255,255,255,0.03);
      padding: 8px 12px;
      border-radius: 8px;
      font-size: 13px;
      color: #dfeff5;
      box-shadow: 0 6px 18px rgba(2,6,23,0.5);
    }
    .team-member .nim { display:block; color: #9fb2bf; font-size:12px; margin-top:4px; }
  </style>
</head>
<body>
  <div class="bg-animated"></div>

  <header class="site-header">
    <div class="brand">
      <div class="logo">⟂</div>
      <div>
        <h1>Portal Keamanan Data</h1>
        <p class="subtitle">Portal Praktikum Kemanan Data</p>
      </div>
    </div>
  </header>

  <main class="container">
    <section class="intro-card">
      <h2>Selamat datang, Wahyu !</h2>
      <p>Pilih modul di bawah ini. Versi <strong>safe</strong> (secure) dan <strong>vuln</strong> (vulnerable) disediakan untuk latihan.</p>
    </section>

    <section class="grid-portals">
      <a class="portal-card neon" href="sql_injection/">
        <div class="icon">🧾</div>
        <h3>SQL Injection</h3>
        <p>Analisa & mitigation</p>
      </a>

      <a class="portal-card neon" href="xss/">
        <div class="icon">💬</div>
        <h3>XSS</h3>
        <p>Cross-Site Scripting playground</p>
      </a>

      <a class="portal-card neon" href="file_upload/">
        <div class="icon">📁</div>
        <h3>File Upload</h3>
        <p>Upload handling & validation</p>
      </a>

      <a class="portal-card neon" href="broken_access_control/">
        <div class="icon">🔐</div>
        <h3>Broken Access Control</h3>
        <p>Auth & IDOR demos</p>
      </a>
    </section>

    <section class="footer-notes">
      <small>Drop folder <code>security-portal</code> into XAMPP <code>htdocs</code> and open <code>http://localhost/security-portal/</code></small>

      <!-- Nama pembuat -->
      <div class="team-list" aria-label="Create By">
        <div class="team-member">
          Wahyu Hadi Wibowo
          <span class="nim">(C2C023116)</span>
        </div>
      </div>
    </section>
  </main>

  <script src="assets/js/main.js"></script>
</body>
</html>
