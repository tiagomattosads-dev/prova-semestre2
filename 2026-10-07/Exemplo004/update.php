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

// 2) Salvar (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['id'] ?? 0);
  $nome = trim($_POST['nome'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $nasc = trim($_POST['nascimento'] ?? '');
  $ativo = isset($_POST['ativo']) ? 1 : 0;

  if ($id>0 && $nome && $email && preg_match('/^\d{4}-\d{2}-\d{2}$/', $nasc)) {
    $st = $pdo->prepare("UPDATE alunos SET nome=:n, email=:e, nascimento=:d, ativo=:a WHERE id=:id");
    $st->execute([':n'=>$nome, ':e'=>$email, ':d'=>$nasc, ':a'=>$ativo, ':id'=>$id]);
    $msg = "Aluno #$id atualizado.";
    // recarrega
    $st = $pdo->prepare("SELECT * FROM alunos WHERE id = :id");
    $st->execute([':id'=>$id]);
    $aluno = $st->fetch();
  } else {
    $msg = "Preencha os dados corretamente.";
  }
}
?>
<!doctype html><meta charset="utf-8"><title>Alterar</title>
<h1>Alterar aluno</h1>
<?php if ($msg): ?><p><?= h($msg) ?></p><?php endif; ?>

<form method="get" action="">
  <p>Carregar por ID: <input name="id" type="number" min="1" required>
  <button>Carregar</button></p>
</form>

<?php if ($aluno): ?>
<hr>
<form method="post" action="">
  <input type="hidden" name="id" value="<?= (int)$aluno['id'] ?>">
  <p>Nome*: <input name="nome" required value="<?= h($aluno['nome']) ?>"></p>
  <p>E-mail*: <input type="email" name="email" required value="<?= h($aluno['email']) ?>"></p>
  <p>Nascimento* (AAAA-MM-DD): <input type="date" name="nascimento" required value="<?= h($aluno['nascimento']) ?>"></p>
  <p><label><input type="checkbox" name="ativo" <?= $aluno['ativo'] ? 'checked' : '' ?>> Ativo</label></p>
  <p><button>Salvar alterações</button></p>
</form>
<?php endif; ?>

<p><a href="menu.php">Voltar ao menu</a></p>
