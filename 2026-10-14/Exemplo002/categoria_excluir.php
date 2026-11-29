<?php
require 'db.php';
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die('ID inválido. <a href="categorias_listar.php">Voltar</a>');

try {
  $st = $pdo->prepare('DELETE FROM categoria WHERE id = :id');
  $st->execute([':id' => $id]);
  header('Location: categorias_listar.php');
  exit;
} catch (PDOException $e) {
  // Se houver produtos vinculados, o InnoDB impedirá a exclusão (ON DELETE RESTRICT)
  echo 'Não foi possível excluir. Há produtos vinculados a esta categoria. ';
  echo '<a href="categorias_listar.php">Voltar</a>';
}
