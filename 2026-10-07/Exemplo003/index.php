<?php
require __DIR__ . '/db.php';

// mensagens (?ok=1&msg=...)
$ok  = isset($_GET['ok']) && $_GET['ok'] !== '';
$msg = isset($_GET['msg']) ? h($_GET['msg']) : '';

// busca opcional
$q = trim($_GET['q'] ?? '');
if ($q !== '') {
  $st = $pdo->prepare("SELECT * FROM alunos WHERE nome LIKE :t OR email LIKE :t ORDER BY id DESC");
  $st->execute([':t' => "%{$q}%"]);
} else {
  $st = $pdo->query("SELECT * FROM alunos ORDER BY id DESC");
}
$rows = $st->fetchAll();
?>
<!doctype html>
<meta charset="utf-8">
<title>Alunos — Lista</title>

<h1>Alunos</h1>

<?php if ($ok || $msg): ?>
  <p style="padding:6px;border:1px solid #ccc">
    <?= $msg ?: ($ok ? 'Operação realizada.' : 'Erro na operação.') ?>
  </p>
<?php endif; ?>

<form method="get" action="">
  <input name="q" placeholder="Buscar nome ou e-mail" value="<?= h($q) ?>">
  <button>Buscar</button>
  <a href="index.php">Limpar</a>
</form>

<p><a href="form.php">+ Incluir novo aluno</a></p>

<table border="1" cellpadding="6" cellspacing="0">
  <tr>
    <th>ID</th><th>Nome</th><th>E-mail</th><th>Nascimento</th><th>Ativo</th><th>Criado em</th><th>Ações</th>
  </tr>
  <?php if (!$rows): ?>
    <tr><td colspan="7">Nenhum registro.</td></tr>
  <?php else: foreach ($rows as $r): ?>
    <tr>
      <td><?= (int)$r['id'] ?></td>
      <td><?= h($r['nome']) ?></td>
      <td><?= h($r['email']) ?></td>
      <td><?= h($r['nascimento']) ?></td>
      <td><?= $r['ativo'] ? 'Sim' : 'Não' ?></td>
      <td><?= h($r['criado_em']) ?></td>
      <td>
        <a href="form.php?id=<?= (int)$r['id'] ?>">Editar</a> |
        <a href="excluir.php?id=<?= (int)$r['id'] ?>" onclick="return confirm('Excluir aluno #<?= (int)$r['id'] ?>?')">Excluir</a>
      </td>
    </tr>
  <?php endforeach; endif; ?>
</table>

<p style="color:#666">Dica: para zerar IDs em testes: <code>TRUNCATE TABLE alunos;</code></p>
