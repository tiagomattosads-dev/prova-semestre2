<?php
require __DIR__ . '/db.php';

$id         = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$nome       = trim($_POST['nome'] ?? '');
$email      = trim($_POST['email'] ?? '');
$nascimento = trim($_POST['nascimento'] ?? '');
$ativo      = isset($_POST['ativo']) ? 1 : 0;

function back($ok, $msg) {
  $msg = urlencode($msg);
  $base = rtrim(dirname($_SERVER['REQUEST_URI']), '/\\');
  header("Location: {$base}/index.php?ok=" . ($ok ? '1' : '') . "&msg={$msg}");
  exit;
}

// validação simples
if ($nome === '' || $email === '' || $nascimento === '') back(false, 'Preencha todos os campos obrigatórios.');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) back(false, 'E-mail inválido.');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $nascimento)) back(false, 'Data no formato AAAA-MM-DD.');

try {
  if ($id > 0) {
    // UPDATE
    $sql = "UPDATE alunos
            SET nome = :nome, email = :email, nascimento = :nascimento, ativo = :ativo
            WHERE id = :id";
    $st = $pdo->prepare($sql);
    $st->execute([
      ':nome' => $nome, ':email' => $email, ':nascimento' => $nascimento, ':ativo' => $ativo, ':id' => $id
    ]);
    back(true, "Aluno #{$id} atualizado.");
  } else {
    // INSERT
    $sql = "INSERT INTO alunos (nome, email, nascimento, ativo)
            VALUES (:nome, :email, :nascimento, :ativo)";
    $st = $pdo->prepare($sql);
    $st->execute([
      ':nome' => $nome, ':email' => $email, ':nascimento' => $nascimento, ':ativo' => $ativo
    ]);
    $novoId = (int)$pdo->lastInsertId();
    back(true, "Aluno inserido! ID: {$novoId}");
  }
} catch (PDOException $e) {
  back(false, 'Erro ao salvar: ' . $e->getMessage());
}
