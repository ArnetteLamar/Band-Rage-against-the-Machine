<?php
require __DIR__ . '/includes/config.php';
require __DIR__ . '/includes/helpers.php';

if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }
$redirect = $_SERVER['REQUEST_URI'] ?? (base_url() . '/index.php');
if (empty($_SESSION['user']) || !is_array($_SESSION['user'])) {
  header('Location: ' . rtrim(base_url(), '/') . '/auth/login.php?redirect=' . urlencode($redirect));
  exit;
}

// Utilizador da sessão
$sessionUser = $_SESSION['user'];

// (Opcional) Ler da BD para dados atualizados
$user = $sessionUser;
try {
  if (!empty($sessionUser['id'])) {
    $st = $pdo->prepare('SELECT id, username, email, role, profile_pic FROM users WHERE id = ? LIMIT 1');
    $st->execute([(int)$sessionUser['id']]);
    $row = $st->fetch();
    if ($row) { $user = $row; }
  }
} catch (Throwable $e) {}

$avatar = !empty($user['profile_pic'])
  ? $user['profile_pic']
  : (base_url() . '/uploads/img/avatar-default.png');

$isAdmin = (($_SESSION['user']['role'] ?? '') === 'admin');

$page_title = 'Perfil';
$logo_src   = base_url() . '/uploads/img/logoRage.png';
require __DIR__ . '/partials/header.php';
?>
<div class="container">
  <h1 class="text-danger mb-4">O meu perfil</h1>

  <div class="row g-4 align-items-center">
    <div class="col-auto">
      <img src="<?= h($avatar) ?>" alt="Avatar" width="120" height="120"
           style="object-fit:cover;border-radius:12px;border:2px solid #f25050">
    </div>
    <div class="col">
      <p class="mb-1"><strong>Username:</strong> <?= h($user['username'] ?? ($sessionUser['username'] ?? '')) ?></p>
      <p class="mb-1"><strong>Email:</strong> <?= h($user['email'] ?? ($sessionUser['email'] ?? '')) ?></p>
      <p class="mb-1">
        <strong>Tipo:</strong> <?= h($user['role'] ?? ($sessionUser['role'] ?? '')) ?>
        <?php if ($isAdmin): ?><span class="badge bg-danger ms-2">Admin</span><?php endif; ?>
      </p>

      <div class="mt-2 d-flex gap-2 flex-wrap">
        <?php if ($isAdmin): ?>
          <a class="btn btn-outline-danger" href="<?= h(base_url()) ?>/admin/index.php">
            <i class="fa-solid fa-gauge-high me-1"></i> Painel Admin
          </a>
        <?php endif; ?>

        <a class="btn btn-outline-danger" href="<?= h(base_url()) ?>/index.php">Voltar ao site</a>
        <a class="btn btn-secondary" href="<?= h(base_url()) ?>/uploads/avatars.php">
          <i class="fa-solid fa-camera me-1"></i> Alterar foto
        </a>
        <a class="btn btn-danger" href="<?= h(base_url()) ?>/auth/logout.php">Terminar sessão</a>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/partials/footer.php'; ?>
