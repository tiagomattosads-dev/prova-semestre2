<?php
session_start();
session_unset();
session_destroy();
$base = rtrim(dirname($_SERVER['PHP_SELF']), '/\\');
header("Location: {$base}/login.php?msg=" . urlencode("Sessão encerrada."));
