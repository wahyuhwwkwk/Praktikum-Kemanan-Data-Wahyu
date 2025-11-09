<?php
// vuln list shows all items (demo). Try DB if available, else static.
$items = [];
$dbPath = __DIR__ . '/../../lib/db.php';
if(file_exists($dbPath)){
  try {
    require_once $dbPath;
    $pdo = getDB();
    $items = $pdo->prepare("SELECT id,title,owner_id FROM items WHERE module='broken_access_control' ORDER BY id DESC");
    $items->execute();
    $items = $items->fetchAll(PDO::FETCH_ASSOC);
  } catch(Exception $e){
    $items = [];
  }
}
if(empty($items)){
  $items = [
    ['id'=>0,'title'=>'Public sample 1','owner_id'=>1],
    ['id'=>0,'title'=>'Public sample 2','owner_id'=>2]
  ];
}
?>
<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="../../assets/css/style.css"><title>Broken AC Vuln</title></head><body>
<header class="site-header"><a href="../">← Back</a></header>
<main class="container">
  <h2>Broken Access Control (VULN)</h2>
  <ul><?php foreach($items as $it): ?>
    <li><?=htmlspecialchars($it['title'])?> — owner_id: <?=htmlspecialchars($it['owner_id'])?> — <a href="view.php?id=<?=urlencode($it['id'])?>">view</a></li>
  <?php endforeach; ?></ul>
</main></body></html>
