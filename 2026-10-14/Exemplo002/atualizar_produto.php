<?php
require 'db.php';
$id = (int)($_POST['id'] ?? 0);
$nome = trim($_POST['nome'] ?? '');
$preco = $_POST['preco'] ?? '';
$categoria_id = (int)($_POST['categoria_id'] ?? 0);

if ($id <= 0 || $nome === '' || $preco === '' || $categoria_id <= 0)
  die('Dados inválidos. <a href="produtos_listar.php">Voltar</a>');

$ck = $pdo->prepare('SELECT id FROM categoria WHERE id = :id');
$ck->execute([':id' => $categoria_id]);
if (!$ck->fetch()) die('Categoria inválida. <a href="produtos_listar.php">Voltar</a>');

$st = $pdo->prepare('UPDATE produto SET nome=:n, preco=:p, categoria_id=:c WHERE id=:id');
$st->execute([':n'=>$nome, ':p'=>$preco, ':c'=>$categoria_id, ':id'=>$id]);

header('Location: produtos_listar.php');
exit;
