<?php
// lib/auth.php - simple session auth helpers
require_once __DIR__ . '/db.php';
session_start();
function current_user(){
  if(!isset($_SESSION['user_id'])) return null;
  $pdo = getDB();
  $st = $pdo->prepare("SELECT id,username,role FROM users WHERE id=?");
  $st->execute([$_SESSION['user_id']]);
  return $st->fetch(PDO::FETCH_ASSOC) ?: null;
}
function require_login(){
  if(!isset($_SESSION['user_id'])){
    header("Location: /security-portal/broken_access_control/login.php");
    exit;
  }
}
