<?php
// /Banda/auth/register.php
require __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../includes/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) { session_start(); }

// Se já está autenticado, vai para o perfil
if (!empty($_SESSION['user'])) {
  header('Location: ' . rtrim(base_url(), '/') . '/profile.php');
  exit;
}

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $email    = trim($_POST['email'] ?? '');
  $passRaw  = $_POST['password'] ?? '';
  $pass2    = $_POST['password_confirm'] ?? '';
  $role     = 'user'; 
  $profilePicWeb = null;

  // Validações
  if ($username === '' || $email === '' || $passRaw === '' || $pass2 === '') {
    $err = 'Preenche username, email e ambas as passwords.';
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $err = 'Email inválido.';
  } elseif ($passRaw !== $pass2) {
    $err = 'As passwords não coincidem.';
  } elseif (strlen($passRaw) < 8) {
    $err = 'A password deve ter pelo menos 8 caracteres.';
  } else {
    // Foto (opcional)
    if (!empty($_FILES['profile_pic']['name']) && is_uploaded_file($_FILES['profile_pic']['tmp_name'])) {
      $okTypes = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
      $finfo   = finfo_open(FILEINFO_MIME_TYPE);
      $mime    = finfo_file($finfo, $_FILES['profile_pic']['tmp_name']);
      finfo_close($finfo);

      if (!isset($okTypes[$mime])) {
        $err = 'Formato de imagem não suportado. Usa JPG, PNG, WEBP ou GIF.';
      } else {
        $ext  = $okTypes[$mime];
        $dir  = __DIR__ . '/../uploads/avatars';
        if (!is_dir($dir)) { @mkdir($dir, 0775, true); }
        $fname   = 'u' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $destFs  = $dir . '/' . $fname;
        $destWeb = rtrim(base_url(), '/') . '/uploads/avatars/' . $fname;

        if (!move_uploaded_file($_FILES['profile_pic']['tmp_name'], $destFs)) {
          $err = 'Falha ao guardar a imagem do perfil.';
        } else {
          $profilePicWeb = $destWeb;
        }
      }
    }
  }

  if ($err === '') {
    try {
      // Ver se email já existe
      $st = $pdo->prepare('SELECT id FROM users WHERE email=? LIMIT 1');
      $st->execute([$email]);
      if ($st->fetch()) {
        $err = 'Este email já está registado.';
      } else {
        // Criar utilizador
        $hash = password_hash($passRaw, PASSWORD_DEFAULT);
        $st = $pdo->prepare('INSERT INTO users (username,email,password,role,profile_pic) VALUES (?,?,?,?,?)');
        $st->execute([$username, $email, $hash, $role, $profilePicWeb]);
        $newId = (int)$pdo->lastInsertId();

        // Iniciar sessão imediatamente
        $_SESSION['user'] = [
          'id'          => $newId,
          'username'    => $username,
          'email'       => $email,
          'role'        => $role,
          'profile_pic' => $profilePicWeb,
        ];
        $_SESSION['user_id'] = $newId; 

        // Vai para o perfil
        header('Location: ' . rtrim(base_url(), '/') . '/profile.php');
        exit;
      }
    } catch (Throwable $e) {
      $err = 'Erro ao registar. Tenta novamente.';
      
    }
  }
}

$page_title = 'Registar';
$logo_src   = base_url() . '/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';
?>
<div class="container card bg-dark border border-secondary p-4" style="max-width:560px">
  <h1 class="text-danger mb-3">Criar conta</h1>

  <?php if ($err): ?>
    <div class="text text-danger py-2"><?= h($err) ?></div>
  <?php endif; ?>

  <form class="auth-form" method="post" enctype="multipart/form-data" onsubmit="return checkPwMatch()">
    <label class="form-label text-danger">Username:</label>
    <input class="form-control mb-2" type="text" name="username" required value="<?= h($_POST['username'] ?? '') ?>">

    <label class="form-label text-danger">Email:</label>
    <input class="form-control mb-2" type="email" name="email" required value="<?= h($_POST['email'] ?? '') ?>">

<label class="form-label text-danger">Password:</label>
          <div class="input-group mb-2">
          <input class="form-control" type="password" name="password" id="reg_pw" minlength="8" autocomplete="new-password" required>
          <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#reg_pw" aria-label="Mostrar/ocultar password">
    <i class="fa-solid fa-eye"></i>
  </button>
</div>

<label class="form-label text-danger">Confirmação da Password:</label>
          <div class="input-group mb-3">
          <input class="form-control" type="password" name="password_confirm" id="reg_pw2" minlength="8" autocomplete="new-password" required>
          <button class="btn btn-outline-secondary toggle-password" type="button" data-target="#reg_pw2" aria-label="Mostrar/ocultar password">
    <i class="fa-solid fa-eye"></i>
  </button>
</div>


    <label class="form-label">Foto de perfil (opcional)</label>
    <input class="form-control mb-3" type="file" name="profile_pic" accept="image/*">

    <button class="btn btn-danger w-100">Registar</button>
  </form>

  <script>
    function checkPwMatch() {
      const a = document.getElementById('pw').value;
      const b = document.getElementById('pw2').value;
      if (a !== b) {
        alert('As passwords não coincidem.');
        return false;
      }
      return true;
    }
  </script>

  <p class="mt-3 text-secondary">
    Já tens conta? <a class="link-light" href="<?= h(base_url()) ?>/auth/login.php">Entrar</a>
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
