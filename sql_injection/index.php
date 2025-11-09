<?php
// sql_injection/index.php
$title = "SQL Injection Module";
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?=htmlspecialchars($title)?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <header class="site-header"><div class="brand"><div class="logo">⟂</div><div><h1><?=htmlspecialchars($title)?></h1></div></div>
  <nav class="nav-right"><a href="../">← Home</a></nav></header>

  <main class="container">
    <section class="intro-card">
      <h2><?=htmlspecialchars($title)?></h2>
      <p>Pilih versi:</p>
      <p><a class="portal-card" href="safe/list.php">Safe (secure)</a>  <a class="portal-card" href="vuln/list.php">Vuln (vulnerable)</a></p>
    </section>
  </main>
</body>
</html>
