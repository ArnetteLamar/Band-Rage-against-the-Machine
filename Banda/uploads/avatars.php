<?php
// /Banda/uploads/avatars.php  (ATENÇÃO: php dentro de /uploads é menos seguro)
require __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/auth.php';

if (session_status() !== PHP_SESSION_ACTIVE) session_start();
require_login();

$page_title = 'Alterar foto de perfil';
$logo_src   = base_url() . '/uploads/img/logoRage.png';

// Utilizador atual
$user = current_user($pdo); // <-- sem aspas!
if (!$user) { header('Location: ' . base_url() . '/auth/login.php'); exit; }

$oldAvatar = $user['profile_pic'] ?: (base_url() . '/uploads/img/avatar-default.png');

$err = '';
$ok  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (empty($_FILES['photo']['name']) || !is_uploaded_file($_FILES['photo']['tmp_name'])) {
    $err = 'Escolhe uma imagem.';
  } elseif (($_FILES['photo']['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
    $err = 'Falha no upload (erro do PHP).';
  } elseif (($_FILES['photo']['size'] ?? 0) > 2*1024*1024) { // 2MB
    $err = 'Imagem demasiado grande (máx. 2MB).';
  } else {
    $finfo   = new finfo(FILEINFO_MIME_TYPE);
    $mime    = $finfo->file($_FILES['photo']['tmp_name']);
    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp','image/gif'=>'gif'];
    if (!isset($allowed[$mime])) {
      $err = 'Formato inválido. Usa JPG, PNG, WEBP ou GIF.';
    } else {
      // FS real da pasta /Banda/uploads/avatars (subir uma pasta a partir de /Banda/uploads)
      $avatarsFs = dirname(__DIR__) . '/uploads/avatars';
      if (!is_dir($avatarsFs)) { @mkdir($avatarsFs, 0775, true); }

      $ext     = $allowed[$mime];
      $fname   = 'av_' . (int)$user['id'] . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
      $destFs  = $avatarsFs . '/' . $fname;
      $destWeb = rtrim(base_url(), '/') . '/uploads/avatars/' . $fname;

      if (!move_uploaded_file($_FILES['photo']['tmp_name'], $destFs)) {
        $err = 'Não foi possível guardar a imagem (permissões?).';
      } else {
        // apaga avatar antigo se for da nossa pasta
        $old = $user['profile_pic'] ?? '';
        $base = rtrim(base_url(), '/');
        if ($old && str_starts_with($old, $base . '/uploads/avatars/')) {
          $oldRel = ltrim(substr($old, strlen($base)), '/');        // ex: uploads/avatars/xxx.jpg
          $oldFs  = dirname(__DIR__) . '/' . $oldRel;               // /Banda/uploads/avatars/xxx.jpg
          if (is_file($oldFs)) @unlink($oldFs);
        }

        // Atualiza BD
        $upd = $pdo->prepare('UPDATE users SET profile_pic=? WHERE id=?');
        $upd->execute([$destWeb, (int)$user['id']]);

        // Refresca sessão
        if (function_exists('refresh_session_user')) refresh_session_user($pdo);
        $user      = current_user($pdo);
        $oldAvatar = $user['profile_pic'] ?: (base_url() . '/uploads/img/avatar-default.png');
        $ok        = 'Avatar atualizado com sucesso!';
      }
    }
  }
}

require __DIR__ . '/../partials/header.php';
?>
<div class="container" style="max-width:720px">
  <h1 class="text-danger mb-4">Alterar foto de perfil</h1>

  <?php if ($err): ?><div class="alert alert-danger"><?= h($err) ?></div><?php endif; ?>
  <?php if ($ok):  ?><div class="alert alert-success"><?= h($ok) ?></div><?php endif; ?>

  <div class="row g-4 align-items-center">
    <div class="col-auto">
      <img src="<?= h($oldAvatar) ?>" alt="Avatar atual" width="140" height="140"
           style="object-fit:cover;border-radius:14px;border:2px solid #f25050">
    </div>
    <div class="col">
      <form method="post" enctype="multipart/form-data" class="bg-dark border border-secondary rounded p-3">
        <label class="form-label">Nova foto (JPG/PNG/WEBP/GIF, máx. 2MB)</label>
        <input class="form-control mb-3" type="file" name="photo"
               accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif" required>

        <div class="d-flex gap-2">
          <button class="btn btn-danger"><i class="fa-solid fa-floppy-disk me-1"></i> Guardar</button>
          <a class="btn btn-outline-light" href="<?= h(base_url()) ?>/profile.php">Cancelar</a>
        </div>
      </form>
      <p class="text-secondary small mt-3">Dica: usa imagem quadrada; o recorte é feito no display.</p>
    </div>
  </div>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
