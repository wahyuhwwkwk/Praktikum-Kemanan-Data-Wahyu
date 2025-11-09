<?php
// sql_injection/vuln/list.php
$module = 'sql_injection';
$items = [];

// try DB but intentionally show raw output (demo). guard exceptions to avoid crash.
$dbPath = __DIR__ . '/../../lib/db.php';
if (file_exists($dbPath)) {
    try {
        require_once $dbPath;
        $pdo = getDB();

        // use a parameter that demonstrates vulnerability when user supplies it;
        // but we will sanitize to avoid SQL syntax error while keeping the concept
        $qmodule = isset($_GET['module']) ? $_GET['module'] : $module;
        // intentionally concatenated for demo but escape single quote to avoid syntax error
        $sql = "SELECT id,title,content FROM items WHERE module='" . str_replace("'", "''", $qmodule) . "' ORDER BY id DESC";
        $items = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    } catch(Exception $e) {
        $items = [];
    }
}

// fallback sample items if DB empty/unavailable
if (empty($items)) {
    $items = [
      ['id'=>0,'title'=>"Vuln sample 1",'content'=>"Demo content"],
      ['id'=>0,'title'=>"Vuln sample 2",'content'=>"Demo content"]
    ];
}
?>
<!doctype html><html><head><meta charset="utf-8"><link rel="stylesheet" href="../../assets/css/style.css"><title>Vuln - <?=htmlspecialchars($module)?></title></head><body>
<header class="site-header"><a href="../">← Back</a></header>
<main class="container">
  <h2>Vulnerable — <?=htmlspecialchars(ucwords(str_replace('_',' ',$module)))?> (Demo)</h2>
  <p>Versi rentan (untuk pembelajaran). Jika DB tidak ada, tampil contoh statis.</p>

  <form method="get" style="margin-bottom:12px;">
    <label>module: <input name="module" value="<?=htmlspecialchars($_GET['module'] ?? $module)?>"></label>
    <button>Apply</button>
  </form>

  <?php foreach($items as $it): ?>
    <article style="margin-bottom:12px">
      <h3><?= isset($it['title']) ? htmlspecialchars($it['title']) : 'Untitled' ?></h3>
      <div><?= isset($it['content']) ? $it['content'] : '' /* raw output for demo */ ?></div>
    </article>
  <?php endforeach; ?>

  <p><a href="../">Back to module</a></p>
</main>
</body></html>
