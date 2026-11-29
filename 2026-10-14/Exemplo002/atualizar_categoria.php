<?php
require 'db.php';
$id = (int)($_POST['id'] ?? 0);
$nome = trim($_POST['nome'] ?? '');

if ($id <= 0 || $nome === '') die('Dados inválidos. <a href="categorias_listar.php">Voltar</a>');

$st = $pdo->prepare('UPDATE categoria SET nome = :nome WHERE id = :id');
$st->execute([':nome' => $nome, ':id' => $id]);

header('Location: categorias_listar.php');
exit;
