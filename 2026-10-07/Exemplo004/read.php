<?php require __DIR__ . '/auth.php'; require __DIR__ . '/db.php';
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
  $st = $pdo->prepare("SELECT * FROM alunos WHERE nome LIKE :t OR email LIKE :t ORDER BY id DESC");
  $st->execute([':t'=>"%{$q}%"]);
} else {
  $st = $pdo->query("SELECT * FROM alunos ORDER BY id DESC");
}
$rows = $st->fetchAll();
?>
<!doctype html><meta charset="utf-8"><title>Consultar</title>
<h1>Consultar alunos</h1>
<form method="get" action="">
  <input name="q" placeholder="Buscar por nome ou e-mail" value="<?= h($q) ?>">
  <button>Buscar</button> <a href="read.php">Limpar</a>
</form>
<table border="1" cellpadding="6" cellspacing="0">
  <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Nascimento</th><th>Ativo</th><th>Criado em</th></tr>
  <?php if (!$rows): ?>
    <tr><td colspan="6">Nenhum registro encontrado.</td></tr>
  <?php else: foreach ($rows as $r): ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><?= h($r['nome']) ?></td>
      <td><?= h($r['email']) ?></td>
      <td><?= h($r['nascimento']) ?></td>
      <td><?= $r['ativo'] ? 'Sim' : 'Não' ?></td>
      <td><?= h($r['criado_em']) ?></td>
    </tr>
  <?php endforeach; endif; ?>
</table>
<p><a href="menu.php">Voltar ao menu</a></p>
