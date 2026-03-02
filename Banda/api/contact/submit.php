<?php
// /Banda/api/contact/submit.php
require __DIR__ . '/../../includes/helpers.php';
require __DIR__ . '/../../includes/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok'=>false,'error'=>'Método inválido']); exit;
}

$nome     = trim($_POST['nome'] ?? '');
$email    = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$assunto  = trim($_POST['assunto'] ?? '');
$mensagem = trim($_POST['mensagem'] ?? '');
// Honeypot anti-spam:
$trap     = trim($_POST['website'] ?? '');

if ($trap !== '') { 
  echo json_encode(['ok'=>true]); exit; 
}

$errors = [];
if ($nome === '')                               $errors[] = 'Indica o nome.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido.';
if ($assunto === '')                            $errors[] = 'Seleciona um assunto.';
if ($mensagem === '')                           $errors[] = 'Escreve a mensagem.';

if ($errors) {
  http_response_code(422);
  echo json_encode(['ok'=>false,'error'=>implode(' ', $errors)]);
  exit;
}

try {
  // garantir que a tabela existe (idempotente)
  $pdo->exec("
    CREATE TABLE IF NOT EXISTS contact_messages (
      id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
      nome VARCHAR(120) NOT NULL,
      email VARCHAR(190) NOT NULL,
      telefone VARCHAR(40) NULL,
      assunto VARCHAR(60) NOT NULL,
      mensagem TEXT NOT NULL,
      ip VARCHAR(45) NULL,
      user_agent VARCHAR(255) NULL,
      created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      INDEX (email), INDEX (assunto), INDEX (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  ");

  $ip = $_SERVER['REMOTE_ADDR']      ?? '';
  $ua = $_SERVER['HTTP_USER_AGENT']  ?? '';

  $st = $pdo->prepare('
    INSERT INTO contact_messages (nome,email,telefone,assunto,mensagem,ip,user_agent,created_at)
    VALUES (?,?,?,?,?,?,?,NOW())
  ');
  $st->execute([$nome,$email,$telefone,$assunto,$mensagem,$ip,$ua]);

  echo json_encode(['ok'=>true]);
} catch (Throwable $e) {
  // error_log($e->getMessage());
  http_response_code(500);
  echo json_encode(['ok'=>false,'error'=>'Falha ao guardar a mensagem.']);
}
