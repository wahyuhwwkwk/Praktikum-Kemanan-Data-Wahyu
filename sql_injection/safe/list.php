<?php
// sql_injection/safe/list.php
$module = 'sql_injection';
$items = [];

// try to include DB helper if available
$dbPath = __DIR__ . '/../../lib/db.php';
if (file_exists($dbPath)) {
    try {
        require_once $dbPath;
        $pdo = getDB();
        $st = $pdo->prepare("SELECT id,title FROM items WHERE module=? ORDER BY id DESC");
        $st->execute([$module]);
        $items = $st->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        // ignore DB error, fallback to placeholder
        $items = [];
    }
}

// if no items from DB, show placeholder sample items
if (empty($items)) {
    $items = [
      ['id'=>0,'title'=>"Sample {$module} item 1"],
      ['id'=>0,'title'=>"Sample {$module} item 2"]
    ];
}
?>
<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="../../assets/css/style.css"><title>Safe - <?=htmlspecialchars($module)?></title></head><body>
<header class="site-header"><a href="../">← Back</a></header>
<main class="container">
  <h2>Safe — <?=htmlspecialchars(ucwords(str_replace('_',' ',$module)))?></h2>
  <p>Versi aman (prepared statements / escaped output)</p>
  <ul>
    <?php foreach($items as $it): ?>
      <li><?=htmlspecialchars($it['title'])?> <?php if(!empty($it['id'])): ?> — <a href="view.php?id=<?=urlencode($it['id'])?>">view</a><?php endif;?></li>
    <?php endforeach; ?>
  </ul>
  <p><a href="../">Back to module</a></p>
</main>
</body></html>
