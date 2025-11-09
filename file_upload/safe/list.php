<?php
$uploadDir = __DIR__ . '/uploads_safe';
if(!is_dir($uploadDir)) mkdir($uploadDir,0755,true);
$files = array_values(array_diff(scandir($uploadDir), ['.','..']));
?>
<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="../../assets/css/style.css"><title>File Upload Safe</title></head><body>
<header class="site-header"><a href="../">← Back</a></header>
<main class="container">
  <h2>File Upload (Safe)</h2>
  <form method="post" action="upload.php" enctype="multipart/form-data">
    <input type="file" name="file" required>
    <button>Upload (safe)</button>
  </form>
  <h3>Files</h3>
  <ul><?php foreach($files as $f) echo '<li>'.htmlspecialchars($f).'</li>'; ?></ul>
</main></body></html>
