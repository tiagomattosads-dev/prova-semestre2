<?php
require __DIR__ . '/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

function back($ok, $msg) {
  $msg = urlencode($msg);
  $base = rtrim(dirname($_SERVER['REQUEST_URI']), '/\\');
  header("Location: {$base}/index.php?ok=" . ($ok ? '1' : '') . "&msg={$msg}");
  exit;
}

if ($id <= 0) back(false, 'ID inválido.');

try {
  $st = $pdo->prepare("DELETE FROM alunos WHERE id = :id");
  $st->execute([':id' => $id]);
  back(true, "Aluno #{$id} excluído.");
} catch (PDOException $e) {
  back(false, 'Erro ao excluir: ' . $e->getMessage());
}
