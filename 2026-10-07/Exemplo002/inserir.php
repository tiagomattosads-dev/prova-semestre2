<?php
// inserir.php — grava no MySQL e redireciona de volta ao index.php

$host = 'localhost';
$db   = 'escola';   // já criada no phpMyAdmin
$user = 'root';
$pass = '';         // padrão XAMPP
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

// Coleta segura
$nome       = trim($_POST['nome'] ?? '');
$email      = trim($_POST['email'] ?? '');
$nascimento = trim($_POST['nascimento'] ?? '');
$ativo      = isset($_POST['ativo']) ? 1 : 0;

// Validações
if ($nome === '' || $email === '' || $nascimento === '') {
  return redirecionar('index.php', false, 'Preencha todos os campos obrigatórios.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
  return redirecionar('index.php', false, 'E-mail inválido.');
}
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $nascimento)) {
  return redirecionar('index.php', false, 'Data no formato AAAA-MM-DD.');
}

try {
  $pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);

  $sql = "INSERT INTO alunos (nome, email, nascimento, ativo)
          VALUES (:nome, :email, :nascimento, :ativo)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute([
    ':nome'       => $nome,
    ':email'      => $email,
    ':nascimento' => $nascimento,
    ':ativo'      => $ativo,
  ]);

  $id = (int)$pdo->lastInsertId();
  return redirecionar('index.php', true, "Aluno inserido com sucesso! ID: {$id}");

} catch (PDOException $e) {
  return redirecionar('index.php', false, 'Falha ao inserir: ' . $e->getMessage());
}

function redirecionar(string $page, bool $ok, string $msg) {
  $msg = urlencode($msg);
  $okParam = $ok ? '1' : '';
  // Gera URL absoluta para o arquivo no MESMO diretório deste inserir.php
  $base = rtrim(dirname($_SERVER['REQUEST_URI']), '/\\');
  $url  = $base . '/' . ltrim($page, '/');
  header("Location: {$url}?ok={$okParam}&msg={$msg}");
  exit;
}
