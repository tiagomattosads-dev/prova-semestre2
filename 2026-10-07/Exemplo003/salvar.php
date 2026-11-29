<?php
require __DIR__ . '/db.php';

$id         = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$nome       = trim($_POST['nome'] ?? '');
$email      = trim($_POST['email'] ?? '');
$nascimento = trim($_POST['nascimento'] ?? '');
$ativo      = isset($_POST['ativo']) ? 1 : 0;

function go($ok, $msg) {
  header("Location: index.php?ok=" . ($ok ? '1' : '') . "&msg=" . urlencode($msg));
  exit;
}

if ($nome === '' || $email === '' || $nascimento === '') go(false, 'Preencha todos os campos obrigatórios.');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) go(false, 'E-mail inválido.');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $nascimento)) go(false, 'Data no formato AAAA-MM-DD.');

try {
  if ($id > 0) {
    $st = $pdo->prepare("UPDATE alunos SET nome=:n, email=:e, nascimento=:d, ativo=:a WHERE id=:id");
    $st->execute([':n'=>$nome, ':e'=>$email, ':d'=>$nascimento, ':a'=>$ativo, ':id'=>$id]);
    go(true, "Aluno #{$id} atualizado.");
  } else {
    $st = $pdo->prepare("INSERT INTO alunos (nome, email, nascimento, ativo) VALUES (:n, :e, :d, :a)");
    $st->execute([':n'=>$nome, ':e'=>$email, ':d'=>$nascimento, ':a'=>$ativo]);
    $novo = (int)$pdo->lastInsertId();
    go(true, "Aluno inserido! ID: {$novo}");
  }
} catch (PDOException $e) {
  go(false, 'Erro ao salvar: ' . $e->getMessage());
}
