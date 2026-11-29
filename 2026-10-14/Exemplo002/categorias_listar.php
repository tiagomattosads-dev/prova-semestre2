<?php
require 'db.php';
$cats = $pdo->query('SELECT id, nome FROM categoria ORDER BY nome')->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Categorias</title></head>
<body>
  <h2>Categorias</h2>
  <p><a href="categoria_nova.php">Nova Categoria</a> | <a href="index.php">Menu</a></p>

  <?php if (!$cats): ?>
    <p>Nenhuma categoria cadastrada.</p>
  <?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
      <tr><th>ID</th><th>Nome</th><th>Ações</th></tr>
      <?php foreach ($cats as $c): ?>
        <tr>
          <td><?= (int)$c['id'] ?></td>
          <td><?= htmlspecialchars($c['nome']) ?></td>
          <td>
            <a href="categoria_editar.php?id=<?= (int)$c['id'] ?>">Editar</a> |
            <a href="categoria_excluir.php?id=<?= (int)$c['id'] ?>"
               onclick="return confirm('Excluir esta categoria? Produtos vinculados impedirão a exclusão.');">
              Excluir
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</body>
</html>
