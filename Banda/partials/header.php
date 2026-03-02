<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

// Título por defeito
$page_title = $page_title ?? 'Banda/Artista';

// BASE_URL robusto (ex: /Banda)
$docRoot    = rtrim(str_replace('\\','/', $_SERVER['DOCUMENT_ROOT'] ?? ''), '/');
$projRootFs = rtrim(str_replace('\\','/', realpath(__DIR__ . '/..') ?: ''), '/');
$BASE_URL   = str_replace($docRoot, '', $projRootFs) ?: '';

// Logo por defeito (podes definir $logo_src antes deste require)
$logo_src = $logo_src ?? ($BASE_URL . '/uploads/img/logoRage.png');

// Sessão/role
$me       = $_SESSION['user'] ?? null;
$isLogged = is_array($me);
$isAdmin  = (($me['role'] ?? 'user') === 'admin');

// Helper de escape
$esc = function($v){ return function_exists('h') ? h($v) : htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
?>
<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $esc($page_title) ?></title>

  <!-- Bootstrap -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

  <!-- CSS do site -->
  <link rel="stylesheet" href="<?= $esc($BASE_URL) ?>/assets/style.css?v=1">

  <!-- Fontes/Ícones -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lato:wght@300;400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body class="bg-dark text-light">

<header class="site-header py-3 border-bottom border-danger">
  <nav class="container d-flex align-items-center gap-3">
    <!-- Logo -->
    <a href="<?= $esc($BASE_URL) ?>/index.php" class="d-inline-flex align-items-center">
      <img src="<?= $esc($logo_src) ?>" alt="Logo" width="80" height="80" style="object-fit:contain">
    </a>

    <!-- Navegação principal -->
    <ul class="nav ms-3">
      <li class="nav-item"><a class="nav-link text-success" href="<?= $esc($BASE_URL) ?>/index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link text-success" href="<?= $esc($BASE_URL) ?>/sobre.php">Sobre</a></li>
      <li class="nav-item"><a class="nav-link text-success" href="<?= $esc($BASE_URL) ?>/albuns.php">Álbuns</a></li>
      <li class="nav-item"><a class="nav-link text-success" href="<?= $esc($BASE_URL) ?>/tour.php">Tour</a></li>
      <li class="nav-item"><a class="nav-link text-success" href="<?= $esc($BASE_URL) ?>/contactos.php">Contactos</a></li>
      <li class="nav-item"><a class="nav-link text-success" href="<?= $esc($BASE_URL) ?>/shop/products.php">Loja</a></li>
    </ul>

    <!-- Autenticação (lado direito) -->
    <ul class="nav ms-auto align-items-center">
      <?php if ($isAdmin): ?>
        <li class="nav-item">
          <a class="nav-link text-success" href="<?= $esc($BASE_URL) ?>/admin/index.php">
            <i class="fa-solid fa-gauge-high me-1"></i> Admin
          </a>
        </li>
      <?php endif; ?>

      <?php if ($isLogged): ?>
        <li class="nav-item">
          <a class="nav-link text-success" href="<?= $esc($BASE_URL) ?>/profile.php">
            <i class="fa-solid fa-user me-1"></i> Perfil
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-success" href="<?= $esc($BASE_URL) ?>/auth/logout.php">
            <i class="fa-solid fa-right-from-bracket me-1"></i> Sair
          </a>
        </li>
      <?php else: ?>
        <li class="nav-item">
          <a class="nav-link text-success" href="<?= $esc($BASE_URL) ?>/auth/login.php">
            <i class="fa-solid fa-right-to-bracket me-1"></i> Login
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link text-success" href="<?= $esc($BASE_URL) ?>/auth/register.php">
            <i class="fa-solid fa-user-plus me-1"></i> Registar
          </a>
        </li>
      <?php endif; ?>
    </ul>
  </nav>
</header>

<main class="container my-4">
