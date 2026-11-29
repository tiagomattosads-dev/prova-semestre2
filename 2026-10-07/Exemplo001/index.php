

<?php

/*
CREATE DATABASE IF NOT EXISTS escola
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE escola;

CREATE TABLE IF NOT EXISTS alunos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(120) NOT NULL,
  email VARCHAR(120) NOT NULL,
  nascimento DATE NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE alunos ADD UNIQUE KEY uq_alunos_email (email);
*/

// inserir_aluno.php
// Ajuste se você configurou senha para o root
$host = 'localhost';
$db   = 'escola';
$user = 'root';
$pass = ''; // padrão do XAMPP

// Dados fixos do aluno (pré-definidos)
$aluno = [
  'nome'       => 'Oswaldo Peres',
  'email'      => 'oswaldo.peres@example.com',
  'nascimento' => '2000-05-10',
  'ativo'      => 1
];

try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);

  $sql = "INSERT INTO alunos (nome, email, nascimento, ativo)
          VALUES (:nome, :email, :nascimento, :ativo)";
  $stmt = $pdo->prepare($sql);
  $stmt->execute($aluno);

  echo "<h2>Aluno inserido!</h2>";
  echo "<p>ID gerado: <strong>" . (int)$pdo->lastInsertId() . "</strong></p>";

} catch (PDOException $e) {
  http_response_code(500);
  echo "<h2>Erro ao inserir</h2>";
  echo "<pre>" . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . "</pre>";
}
