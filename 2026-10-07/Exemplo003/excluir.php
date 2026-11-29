<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header("Location: index.php?msg=" . urlencode("ID inválido")); exit; }

try {
  $st = $pdo->prepare("DELETE FROM alunos WHERE id = :id");
  $st->execute([':id' => $id]);
  header("Location: index.php?ok=1&msg=" . urlencode("Aluno #{$id} excluído."));
} catch (PDOException $e) {
  header("Location: index.php?msg=" . urlencode("Erro ao excluir: ".$e->getMessage()));
}
exit;
