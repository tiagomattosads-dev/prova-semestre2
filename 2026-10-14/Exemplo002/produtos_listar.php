<?php
require 'db.php';
$sql = 'SELECT p.id, p.nome, p.preco, c.nome AS categoria
        FROM produto p
        JOIN categoria c ON c.id = p.categoria_id
        ORDER BY p.id DESC';
$prods = $pdo->query($sql)->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Produtos</title></head>
<body>
  <h2>Produtos</h2>
  <p><a href="produto_novo.php">Novo Produto</a> | <a href="index.php">Menu</a></p>

  <?php if (!$prods): ?>
    <p>Nenhum produto cadastrado.</p>
  <?php else: ?>
    <table border="1" cellpadding="6" cellspacing="0">
      <tr><th>ID</th><th>Nome</th><th>Preço</th><th>Categoria</th><th>Ações</th></tr>
      <?php foreach ($prods as $p): ?>
        <tr>
          <td><?= (int)$p['id'] ?></td>
          <td><?= htmlspecialchars($p['nome']) ?></td>
          <td><?= number_format((float)$p['preco'], 2, ',', '.') ?></td>
          <td><?= htmlspecialchars($p['categoria']) ?></td>
          <td>
            <a href="produto_editar.php?id=<?= (int)$p['id'] ?>">Editar</a> |
            <a href="produto_excluir.php?id=<?= (int)$p['id'] ?>"
               onclick="return confirm('Excluir este produto?');">Excluir</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>
</body>
</html>
