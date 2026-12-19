<?php
// Database connection (edit credentials for your server, e.g. XAMPP: root / empty password)
session_start();
const DB_HOST='localhost', DB_NAME='creative_studio', DB_USER='root', DB_PASS='';
function db(): ?PDO {
  static $pdo = null;
  if ($pdo) return $pdo;
  try {
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS,
      [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
  } catch (PDOException $e) { return null; }
  return $pdo;
}
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function csrf(){ if(empty($_SESSION['t'])) $_SESSION['t']=bin2hex(random_bytes(16)); return $_SESSION['t']; }
function csrf_ok(){ return isset($_POST['t'],$_SESSION['t']) && hash_equals($_SESSION['t'],$_POST['t']); }
