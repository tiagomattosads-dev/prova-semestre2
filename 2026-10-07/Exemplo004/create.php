<?php require __DIR__ . '/auth.php'; require __DIR__ . '/db.php';
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome = trim($_POST['nome'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $nasc = trim($_POST['nascimento'] ?? '');
  $ativo = isset($_POST['ativo']) ? 1 : 0;

  if ($nome && $email && preg_match('/^\d{4}-\d{2}-\d{2}$/', $nasc)) {
    $st = $pdo->prepare("INSERT INTO alunos (nome, email, nascimento, ativo) VALUES (:n, :e, :d, :a)");
    $st->execute([':n'=>$nome, ':e'=>$email, ':d'=>$nasc, ':a'=>$ativo]);
    $msg = "Aluno inserido com sucesso! ID: " . (int)$pdo->lastInsertId();
  } else {
    $msg = "Preencha todos os campos corretamente.";
  }
}
?>
<!doctype html><meta charset="utf-8"><title>Incluir</title>
<h1>Incluir aluno</h1>
<?php if ($msg): ?><p><?= h($msg) ?></p><?php endif; ?>
<form method="post" action="">
  <p>Nome*: <input name="nome" required></p>
  <p>E-mail*: <input type="email" name="email" required></p>
  <p>Nascimento* (AAAA-MM-DD): <input type="date" name="nascimento" required></p>
  <p><label><input type="checkbox" name="ativo" checked> Ativo</label></p>
  <p><button type="submit">Salvar</button></p>
</form>
<p><a href="menu.php">Voltar ao menu</a></p>
