<?php
require __DIR__ . '/db.php';

// Se vier ?id= carrega para edição; senão, é novo
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$aluno = null;
if ($id > 0) {
  $st = $pdo->prepare("SELECT * FROM alunos WHERE id = :id");
  $st->execute([':id' => $id]);
  $aluno = $st->fetch();
  if (!$aluno) { header("Location: index.php?msg=" . urlencode("Aluno #{$id} não encontrado")); exit; }
}
?>
<!doctype html>
<meta charset="utf-8">
<title><?= $aluno ? "Editar aluno #{$id}" : "Incluir aluno" ?></title>

<h1><?= $aluno ? "Editar aluno #{$id}" : "Incluir aluno" ?></h1>

<form method="post" action="salvar.php">
  <?php if ($aluno): ?>
    <input type="hidden" name="id" value="<?= (int)$aluno['id'] ?>">
  <?php endif; ?>

  <p>
    Nome*:
    <input name="nome" required value="<?= h($aluno['nome'] ?? '') ?>">
  </p>

  <p>
    E-mail*:
    <input type="email" name="email" required value="<?= h($aluno['email'] ?? '') ?>">
  </p>

  <p>
    Nascimento* (AAAA-MM-DD):
    <input type="date" name="nascimento" required value="<?= h($aluno['nascimento'] ?? '') ?>">
  </p>

  <p>
    <label><input type="checkbox" name="ativo" <?= $aluno ? ($aluno['ativo'] ? 'checked' : '') : 'checked' ?>> Ativo</label>
  </p>

  <p>
    <button type="submit"><?= $aluno ? 'Salvar alterações' : 'Incluir' ?></button>
    <a href="index.php">Cancelar</a>
  </p>
</form>
