<?php
// /Banda/includes/auth.php

if (!function_exists('refresh_session_user')) {
  function refresh_session_user(PDO $pdo): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['user']['id'])) return;

    $st = $pdo->prepare('SELECT id, username, email, role, profile_pic FROM users WHERE id=? LIMIT 1');
    $st->execute([ (int)$_SESSION['user']['id'] ]);
    if ($row = $st->fetch(PDO::FETCH_ASSOC)) {
      // atualiza a sessão com o role e restantes campos da BD
      $_SESSION['user'] = [
        'id'          => (int)$row['id'],
        'username'    => $row['username'],
        'email'       => $row['email'],
        'role'        => $row['role'],
        'profile_pic' => $row['profile_pic'] ?? ($_SESSION['user']['profile_pic'] ?? null),
      ];
      // compatibilidade com partes antigas do site
      $_SESSION['user_id'] = (int)$row['id'];
    }
  }
}

if (!function_exists('require_admin')) {
  function require_admin(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    global $pdo; // vamos precisar disto para refrescar
    if ($pdo instanceof PDO) { refresh_session_user($pdo); }

    $role = $_SESSION['user']['role'] ?? '';
    if ($role !== 'admin') {
      http_response_code(403);
      echo 'Acesso negado';
      exit;
    }
  }
}
