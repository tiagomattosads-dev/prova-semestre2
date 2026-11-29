<?php
require 'db.php';

// Busca categorias para preencher o <select>
$cats = $pdo->query('SELECT id, nome FROM categoria ORDER BY nome')->fetchAll();
?>
<!doctype html>
<html lang="pt-br">
<head><meta charset="utf-8"><title>Novo Produto</title></head>
<body>
  <h2>Novo Produto</h2>

  <?php if (count($cats) === 0): ?>
    <p><strong>Você ainda não tem categorias.</strong> Cadastre uma primeiro.</p>
    <p><a href="categoria_nova.php">Cadastrar Categoria</a> | <a href="index.php">Menu</a></p>
  <?php else: ?>
    <form method="post" action="salvar_produto.php">
      <div>
        <label>Nome do produto: <input type="text" name="nome" required></label>
      </div>
      <div>
        <label>Preço: <input type="number" step="0.01" min="0" name="preco" required></label>
      </div>
      <div>
        <label>Categoria:
          <select name="categoria_id" required>
            <option value="">-- selecione --</option>
            <?php foreach ($cats as $c): ?>
              <option value="<?= htmlspecialchars($c['id']) ?>">
                <?= htmlspecialchars($c['nome']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </label>
      </div>
      <button type="submit">Salvar</button>
    </form>
    <p><a href="index.php">Menu</a></p>
  <?php endif; ?>
</body>
</html>
