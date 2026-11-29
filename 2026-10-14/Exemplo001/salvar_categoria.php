<?php
require 'db.php';

$nome = trim($_POST['nome'] ?? '');

if ($nome === '') {
  die('Nome obrigatório. <a href="categoria_nova.php">Voltar</a>');
}

$stmt = $pdo->prepare('INSERT INTO categoria (nome) VALUES (:nome)');
$stmt->execute([':nome' => $nome]);

echo 'Categoria salva com sucesso! <a href="index.php">Menu</a> | <a href="categoria_nova.php">Nova</a>';
