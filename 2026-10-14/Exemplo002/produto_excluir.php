<?php
require 'db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die('ID inválido. <a href="produtos_listar.php">Voltar</a>');

$st = $pdo->prepare('DELETE FROM produto WHERE id = :id');
$st->execute([':id' => $id]);

header('Location: produtos_listar.php');
exit;
