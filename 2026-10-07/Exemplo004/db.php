<?php
// db.php — ajuste user/senha se você alterou no XAMPP
$pdo = new PDO("mysql:host=localhost;dbname=escola;charset=utf8mb4", "root", "", [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
