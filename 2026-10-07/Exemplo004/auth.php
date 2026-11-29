<?php
// auth.php — protege páginas internas
session_start();
if (empty($_SESSION['usuario'])) {
  $base = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
  header("Location: {$base}/login.php?msg=" . urlencode("Faça login para continuar."));
  exit;
}
