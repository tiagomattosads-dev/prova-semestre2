<?php
require 'db.php';

$nome         = trim($_POST['nome'] ?? '');
$preco        = $_POST['preco'] ?? '';
$categoria_id = $_POST['categoria_id'] ?? '';

if ($nome === '' || $preco === '' || $categoria_id === '') {
  die('Todos os campos são obrigatórios. <a href="produto_novo.php">Voltar</a>');
}

// Valida se a categoria existe (boa prática)
$check = $pdo->prepare('SELECT id FROM categoria WHERE id = :id');
$check->execute([':id' => $categoria_id]);
if (!$check->fetch()) {
  die('Categoria inválida. <a href="produto_novo.php">Voltar</a>');
}

$stmt = $pdo->prepare('
  INSERT INTO produto (nome, preco, categoria_id)
  VALUES (:nome, :preco, :categoria_id)
');
$stmt->execute([
  ':nome' => $nome,
  ':preco' => $preco,
  ':categoria_id' => $categoria_id
]);

echo 'Produto salvo com sucesso! <a href="index.php">Menu</a> | <a href="produto_novo.php">Novo</a>';
