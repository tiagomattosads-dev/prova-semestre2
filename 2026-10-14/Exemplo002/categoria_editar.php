<?php
require 'db.php';
$id = (int)($_GET['id'] ?? 0);
$cat = null;

if ($id > 0) {
  $st = $pdo->prepare('SELECT id, nome FROM categoria WHERE id = :id');
  $st->execute([':id' => $id]);
  $cat = $st->fetch();
}
if (!$cat) die('Categoria não encontrada. <a href="categorias_listar.php">Voltar</a>');
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Editar Categoria</title></head>
<body>
  <h2>Editar Categoria</h2>
  <form method="post" action="atualizar_categoria.php">
    <input type="hidden" name="id" value="<?= (int)$cat['id'] ?>">
    <label>Nome: <input type="text" name="nome" required value="<?= htmlspecialchars($cat['nome']) ?>"></label>
    <button type="submit">Atualizar</button>
  </form>
  <p><a href="categorias_listar.php">Voltar</a></p>
</body>
</html>
