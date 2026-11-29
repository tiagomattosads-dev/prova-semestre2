<?php
require 'db.php';
$nome = trim($_POST['nome'] ?? '');
$preco = $_POST['preco'] ?? '';
$categoria_id = (int)($_POST['categoria_id'] ?? 0);

if ($nome === '' || $preco === '' || $categoria_id <= 0)
  die('Todos os campos são obrigatórios. <a href="produto_novo.php">Voltar</a>');

$ck = $pdo->prepare('SELECT id FROM categoria WHERE id = :id');
$ck->execute([':id' => $categoria_id]);
if (!$ck->fetch()) die('Categoria inválida. <a href="produto_novo.php">Voltar</a>');

$st = $pdo->prepare('INSERT INTO produto (nome, preco, categoria_id) VALUES (:n,:p,:c)');
$st->execute([':n'=>$nome, ':p'=>$preco, ':c'=>$categoria_id]);

header('Location: produtos_listar.php');
exit;
