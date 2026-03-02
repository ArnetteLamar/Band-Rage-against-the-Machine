<?php
// /Banda/auth/login.php
require __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../includes/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

// Se já está autenticado, redireciona
if (!empty($_SESSION['user']) && is_array($_SESSION['user'])) {
  $role = $_SESSION['user']['role'] ?? 'user';
  $dest = ($u['role'] === 'admin')
      ? rtrim(base_url(), '/') . '/admin/index.php'   // <-- usa index.php
      : rtrim(base_url(), '/') . '/index.php';

// Respeita ?redirect= se vier e for interno
if (!empty($_GET['redirect']) && strpos((string)$_GET['redirect'], '://') === false) {
  $dest = (string)$_GET['redirect'];
}

header('Location: ' . $dest);
error_log('LOGIN DEST: ' . $dest . ' | base_url=' . base_url());

exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = trim($_POST['email']    ?? '');
  $pass  =        $_POST['password'] ?? '';

  // validações básicas
  if ($email === '' || $pass === '') {
    $err = 'Indica o email e a password.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $err = 'Email inválido.';
  } else {
    // procura o utilizador por email
    $st = $pdo->prepare('SELECT id, username, email, password, role, profile_pic FROM users WHERE email = ? LIMIT 1');
    $st->execute([$email]);
    $u = $st->fetch(); // pode ser array ou false

    if ($u && password_verify($pass, (string)$u['password'])) {
      // guarda na sessão (sem avisos)
      $_SESSION['user'] = [
        'id'          => (int)$u['id'],
        'username'    => (string)$u['username'],
        'email'       => (string)$u['email'],
        'role'        => (string)$u['role'],
        'profile_pic' => $u['profile_pic'] ?? null,
      ];
      $_SESSION['user_id'] = (int)$u['id']; // compatibilidade

    
      $dest = ($u['role'] === 'admin')
            ? rtrim(base_url(), '/') . '/admin/index.php'
            : rtrim(base_url(), '/') . '/index.php';

      
      if (!empty($_GET['redirect'])) {
        $want = (string)$_GET['redirect'];
        if (strpos($want, '://') === false) { 
          $dest = $want;
        }
      }

      header('Location: ' . $dest);
      exit;
    } else {
      $err = 'Credenciais inválidas.';
    }
  }
}


$page_title = 'Entrar';
$logo_src   = base_url() . '/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';
?>
<div class="container card bg-dark border border-secondary p-4" style="max-width:520px">
  <h1 class="text-danger mb-3">Entrar</h1>

  <?php if ($err): ?>
    <div class="alert alert-danger py-2"><?= h($err) ?></div>
  <?php endif; ?>

  <form method="post" action="">
    <label class="form-label text-danger">Email</label>
    <input class="form-control mb-2" type="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>">

   <label class="form-label">Password</label>
        <div class="input-group mb-3">
        <input class="form-control" type="password" name="password" id="login_pw" autocomplete="current-password" required>
          <button class="btn btn-outline-secondary toggle-password" type="button"data-target="#login_pw" aria-label="Mostrar/ocultar password">
    <i class="fa-solid fa-eye"></i>
  </button>
</div>

    <button class="btn btn-danger w-100">Entrar</button>
  </form>

  <p class="mt-3 text-secondary">
    Ainda não tens conta? <a class="link-light" href="<?= h(base_url()) ?>/auth/register.php">Registar</a>
  </p>
</div>
<script>
document.querySelectorAll('.toggle-password').forEach(btn => {
  btn.addEventListener('click', () => {
    const target = document.querySelector(btn.dataset.target);
    if (!target) return;
    const isText = target.type === 'text';
    target.type = isText ? 'password' : 'text';
    const icon = btn.querySelector('i');
    if (icon) {
      icon.classList.toggle('fa-eye',  isText);
      icon.classList.toggle('fa-eye-slash', !isText);
    }
    btn.setAttribute('aria-pressed', String(!isText));
  });
});
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
