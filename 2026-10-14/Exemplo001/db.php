<?php

/*
CREATE DATABASE IF NOT EXISTS loja CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE loja;

CREATE TABLE IF NOT EXISTS categoria (
  id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS produto (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome         VARCHAR(120) NOT NULL,
  preco        DECIMAL(10,2) NOT NULL DEFAULT 0,
  categoria_id INT UNSIGNED NOT NULL,
  CONSTRAINT fk_produto_categoria
    FOREIGN KEY (categoria_id) REFERENCES categoria(id)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
) ENGINE=InnoDB;

*/


// db.php
$host = 'localhost';
$db   = 'loja';
$user = 'root';     // padrão XAMPP
$pass = '';         // padrão XAMPP (vazio)
$dsn  = "mysql:host=$host;dbname=$db;charset=utf8mb4";

try {
  $pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $e) {
  die('Erro na conexão: ' . $e->getMessage());
}
