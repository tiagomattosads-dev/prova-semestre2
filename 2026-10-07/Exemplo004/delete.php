<?php require __DIR__ . '/auth.php'; require __DIR__ . '/db.php';
$msg = ''; $aluno = null;

// 1) Carregar por ID (GET)
if (isset($_GET['id'])) {
  $id = (int)$_GET['id'];
  $st = $pdo->prepare("SELECT * FROM alunos WHERE id = :id");
  $st->execute([':id'=>$id]);
  $aluno = $st->fetch();
  if (!$aluno) $msg = "Aluno #$id não encontrado.";
}

// 2) Confirmar exclusão (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['id'] ?? 0);
  if ($id > 0) {
    $st = $pdo->prepare("DELETE FROM alunos WHERE id = :id");
    $st->execute([':id'=>$id]);
    $msg = "Aluno #$id excluído.";
    $aluno = null;
  } else {
    $msg = "ID inválido.";
  }
}
?>
<!doctype html><meta charset="utf-8"><title>Excluir</title>
<h1>Excluir aluno</h1>
<?php if ($msg): ?><p><?= h($msg) ?></p><?php endif; ?>

<form method="get" action="">
  <p>Carregar por ID: <input name="id" type="number" min="1" required>
  <button>Carregar</button></p>
</form>

<?php if ($aluno): ?>
<hr>
<p>Confirme a exclusão do aluno abaixo:</p>
<ul>
  <li>ID: <?= (int)$aluno['id'] ?></li>
  <li>Nome: <?= h($aluno['nome']) ?></li>
  <li>E-mail: <?= h($aluno['email']) ?></li>
</ul>
<form method="post" action="">
  <input type="hidden" name="id" value="<?= (int)$aluno['id'] ?>">
  <button>Confirmar exclusão</button>
</form>
<?php endif; ?>

<p><a href="menu.php">Voltar ao menu</a></p>
