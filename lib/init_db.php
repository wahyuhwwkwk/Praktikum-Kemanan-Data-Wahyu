<?php
// lib/init_db.php - run once to create SQLite DB and demo data
require_once __DIR__ . '/db.php';
$pdo = getDB();

// create tables
$pdo->exec("CREATE TABLE IF NOT EXISTS items(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  module TEXT NOT NULL,
  title TEXT NOT NULL,
  content TEXT,
  owner_id INTEGER DEFAULT 0
)");
$pdo->exec("CREATE TABLE IF NOT EXISTS users(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  username TEXT UNIQUE,
  password TEXT,
  role TEXT
)");
// insert demo users if none
$stmt = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
if($stmt==0){
  $ins = $pdo->prepare("INSERT INTO users(username,password,role) VALUES(?,?,?)");
  $ins->execute(['admin','admin123','admin']);
  $ins->execute(['alice','alice123','user']);
  $ins->execute(['bob','bob123','user']);
}
// insert demo items if none
$c = $pdo->query("SELECT COUNT(*) FROM items")->fetchColumn();
if($c==0){
  $ins = $pdo->prepare("INSERT INTO items(module,title,content,owner_id) VALUES(?,?,?,?)");
  $ins->execute(['sql_injection','Example Query 1','Sample content for SQLi',1]);
  $ins->execute(['xss','Comment Example','<script>alert("xss")</script>',2]);
  $ins->execute(['file_upload','Uploaded doc','Sample file reference',2]);
  $ins->execute(['broken_access_control','Private note of Bob','Secret note',3]);
}
echo "SQLite DB initialized in data/db.sqlite.\n";
echo "<a href='../'>Back to portal</a>";
