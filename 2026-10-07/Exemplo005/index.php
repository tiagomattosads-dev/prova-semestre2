<?php
require __DIR__ . '/db.php';

// Busca (opcional)
$term = trim($_GET['q'] ?? '');

// Se veio id= para editar, carrega o registro
$editId = isset($_GET['editar']) ? (int)$_GET['editar'] : 0;
$alunoEdicao = null;
if ($editId > 0) {
  $st = $pdo->prepare("SELECT * FROM alunos WHERE id = :id");
  $st->execute([':id' => $editId]);
  $alunoEdicao = $st->fetch();
}

// Lista (com filtro simples por nome/email)
if ($term !== '') {
  $st = $pdo->prepare("
    SELECT * FROM alunos
    WHERE nome LIKE :t OR email LIKE :t
    ORDER BY id DESC LIMIT 100
  ");
  $st->execute([':t' => "%{$term}%"]);
} else {
  $st = $pdo->query("SELECT * FROM alunos ORDER BY id DESC LIMIT 100");
}
$alunos = $st->fetchAll();

// Mensagens (?ok=1&msg=...)
$ok  = isset($_GET['ok']) && $_GET['ok'] !== '';
$msg = isset($_GET['msg']) ? htmlspecialchars($_GET['msg'], ENT_QUOTES, 'UTF-8') : '';
?>
<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <title>CRUD de Alunos (PHP + XAMPP + MySQL)</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{font-family:system-ui,Segoe UI,Arial;max-width:980px;margin:24px auto;padding:0 16px}
    h1,h2{margin:0 0 8px}
    .flex{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
    form.busca{margin:12px 0}
    input,button{padding:10px;border-radius:8px;border:1px solid #ccc}
    button{border:0;background:#0a7;color:#fff;cursor:pointer}
    table{width:100%;border-collapse:collapse;margin-top:12px}
    th,td{border:1px solid #ddd;padding:8px}
    th{background:#f7f7f7}
    .msg{margin:12px 0;padding:10px;border-radius:8px}
    .ok{background:#e8fff3;border:1px solid #b6f0cd;color:#064}
    .erro{background:#ffebee;border:1px solid #ffcdd2;color:#b00020}
    .actions a{margin-right:8px}
    .card{border:1px solid #e5e5e5;border-radius:10px;padding:12px;margin:16px 0}
    .row{display:flex;gap:12px;flex-wrap:wrap}
    .row > label{flex:1;display:grid;gap:6px;min-width:220px}
  </style>
</head>
<body>
  <h1>Alunos</h1>

  <?php if ($ok || $msg): ?>
    <div class="msg <?= $ok ? 'ok' : 'erro' ?>"><?= $msg ?: ($ok ? 'Operação realizada.' : 'Erro na operação.') ?></div>
  <?php endif; ?>

  <form class="busca flex" method="get" action="">
    <input type="text" name="q" placeholder="Buscar por nome ou e-mail" value="<?= htmlspecialchars($term, ENT_QUOTES, 'UTF-8') ?>">
    <button type="submit">Buscar</button>
    <a href="index.php" style="text-decoration:none"><button type="button">Limpar</button></a>
  </form>

  <div class="card">
    <h2><?= $alunoEdicao ? 'Editar Aluno' : 'Novo Aluno' ?></h2>
    <form method="post" action="salvar.php" class="row" novalidate>
      <?php if ($alunoEdicao): ?>
        <input type="hidden" name="id" value="<?= (int)$alunoEdicao['id'] ?>">
      <?php endif; ?>

      <label>
        Nome *
        <input type="text" name="nome" required
               value="<?= htmlspecialchars($alunoEdicao['nome'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
      </label>

      <label>
        E-mail *
        <input type="email" name="email" required
               value="<?= htmlspecialchars($alunoEdicao['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
      </label>

      <label>
        Nascimento * (AAAA-MM-DD)
        <input type="date" name="nascimento" required
               value="<?= htmlspecialchars($alunoEdicao['nascimento'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
      </label>

      <label style="align-items:center;display:flex;gap:8px;flex:0 0 auto;margin-top:10px">
        <input type="checkbox" name="ativo" <?= isset($alunoEdicao) ? ($alunoEdicao['ativo'] ? 'checked' : '') : 'checked' ?>>
        Ativo
      </label>

      <div class="flex">
        <button type="submit"><?= $alunoEdicao ? 'Salvar Alterações' : 'Incluir' ?></button>
        <?php if ($alunoEdicao): ?>
          <a href="index.php"><button type="button">Cancelar</button></a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <h2>Registros</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th><th>Nome</th><th>E-mail</th><th>Nascimento</th><th>Ativo</th><th>Criado em</th><th>Ações</th>
      </tr>
    </thead>
    <tbody>
      <?php if (!$alunos): ?>
        <tr><td colspan="7">Nenhum registro encontrado.</td></tr>
      <?php else: foreach ($alunos as $a): ?>
        <tr>
          <td><?= (int)$a['id'] ?></td>
          <td><?= htmlspecialchars($a['nome'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($a['email'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($a['nascimento'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= $a['ativo'] ? 'Sim' : 'Não' ?></td>
          <td><?= htmlspecialchars($a['criado_em'], ENT_QUOTES, 'UTF-8') ?></td>
          <td class="actions">
            <a href="index.php?editar=<?= (int)$a['id'] ?>">Editar</a>
            <a href="excluir.php?id=<?= (int)$a['id'] ?>" onclick="return confirm('Excluir o aluno #<?= (int)$a['id'] ?>?')">Excluir</a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
    </tbody>
  </table>

  <p style="color:#666;margin-top:12px">
    Dica: para “reiniciar” IDs em testes: <code>TRUNCATE TABLE alunos;</code> no phpMyAdmin (apaga tudo e zera AUTO_INCREMENT).
  </p>
</body>
</html>
