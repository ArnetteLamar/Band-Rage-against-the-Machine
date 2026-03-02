<?php



if (!function_exists('require_admin')) {
  function require_admin(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $role = $_SESSION['user']['role'] ?? '';
    if ($role !== 'admin') {
      http_response_code(403);
      // usa header Location se preferires redirecionar:
      // header('Location: ' . rtrim(base_url(), '/') . '/auth/login.php');
      // exit;

      // ou ecoa uma mensagem curta e sai:
      echo 'Acesso negado';
      exit;
    }
  }
}


// === Auth helpers (patch) ===

if (!function_exists('refresh_session_user')) {
  function refresh_session_user(PDO $pdo): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['user']['id'])) return;

    $st = $pdo->prepare('SELECT id, username, email, role, profile_pic FROM users WHERE id=? LIMIT 1');
    $st->execute([ (int)$_SESSION['user']['id'] ]);
    if ($row = $st->fetch(PDO::FETCH_ASSOC)) {
      $_SESSION['user'] = [
        'id'          => (int)$row['id'],
        'username'    => $row['username'],
        'email'       => $row['email'],
        'role'        => $row['role'],
        'profile_pic' => $row['profile_pic'] ?? ($_SESSION['user']['profile_pic'] ?? null),
      ];
      // compatibilidade com código antigo:
      $_SESSION['user_id'] = (int)$row['id'];
    }
  }
}

if (!function_exists('require_admin')) {
  function require_admin(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    // refresca a sessão com o role atual da BD, se $pdo existir
    if (isset($GLOBALS['pdo']) && $GLOBALS['pdo'] instanceof PDO) {
      refresh_session_user($GLOBALS['pdo']);
    }
    $role = $_SESSION['user']['role'] ?? '';
    if ($role !== 'admin') {
      http_response_code(403);
      echo 'Acesso negado';
      exit;
    }
  }
}

