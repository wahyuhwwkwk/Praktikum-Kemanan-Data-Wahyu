<?php
// lib/db.php - SQLite connection for quick local run
function getDB(){
    $dir = __DIR__ . '/../data';
    if(!is_dir($dir)) mkdir($dir, 0755, true);
    $file = $dir . '/db.sqlite';
    $pdo = new PDO('sqlite:' . $file);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
}
