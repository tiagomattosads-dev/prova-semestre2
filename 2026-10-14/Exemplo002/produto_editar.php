<?php
require 'db.php';
$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT id, nome, preco, categoria_id FROM produto WHERE id = :id');
$st->execute([':id' => $id]);
$prod = $st->fetch();
if (!$prod) die('Produto não encontrado. <a href="produtos_listar.php">Voltar</a>');

$cats = $pdo->query('SELECT id, nome FROM categoria ORDER BY nome')->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Editar Produto</title></head>
<body>
  <h2>Editar Produto</h2>
  <form method="post" action="atualizar_produto.php">
    <input type="hidden" name="id" value="<?= (int)$prod['id'] ?>">
    <div><label>Nome: <input type="text" name="nome" required value="<?= htmlspecialchars($prod['nome']) ?>"></label></div>
    <div><label>Preço: <input type="number" step="0.01" min="0" name="preco" required value="<?= htmlspecialchars($prod['preco']) ?>"></label></div>
    <div>
      <label>Categoria:
        <select name="categoria_id" required>
          <?php foreach ($cats as $c): ?>
            <option value="<?= (int)$c['id'] ?>" <?= ($c['id']==$prod['categoria_id']?'selected':'') ?>>
              <?= htmlspecialchars($c['nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
    </div>
    <button type="submit">Atualizar</button>
  </form>
  <p><a href="produtos_listar.php">Voltar</a></p>
</body>
</html>
