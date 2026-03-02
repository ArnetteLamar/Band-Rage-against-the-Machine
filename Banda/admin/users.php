<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../includes/auth.php';
require_admin();

$page_title = 'Admin — Utilizadores';
$logo_src   = base_url() . '/uploads/img/logoRage.png';

$st = $pdo->query("
  SELECT id, username, email, role, COALESCE(profile_pic, '') AS profile_pic
  FROM users
  ORDER BY id DESC
");
$users = $st->fetchAll();

require __DIR__ . '/../partials/header.php';
?>
<div class="container">
  <h1 class="text mb-3">Utilizadores</h1>

  <?php if (!$users): ?>
    <div class="alert alert-secondary">Sem utilizadores.</div>
  <?php else: ?>
    <div class="table-responsive">
      <table class="table table-dark table-striped align-middle">
        <thead>
          <tr>
            <th>#</th>
            <th>Avatar</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th class="text-end">Ações</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($users as $u): ?>
            <tr>
              <td><?= (int)$u['id'] ?></td>
              <td style="width:64px">
                <?php $img = $u['profile_pic'] ?: (base_url() . '/uploads/img/avatar-default.png'); ?>
                <img src="<?= h($img) ?>" alt="" width="48" height="48" style="object-fit:cover;border-radius:8px">
              </td>
              <td><?= h($u['username']) ?></td>
              <td><?= h($u['email']) ?></td>
              <td>
                <?php if ($u['role']==='admin'): ?>
                  <span class="badge bg-danger">admin</span>
                <?php else: ?>
                  <span class="badge bg-secondary"><?= h($u['role']) ?></span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-light" href="<?= h(base_url()) ?>/admin/user_edit.php?id=<?= (int)$u['id'] ?>">Editar</a>
                <a class="btn btn-sm btn-outline-danger" href="<?= h(base_url()) ?>/admin/user_delete.php?id=<?= (int)$u['id'] ?>"
                   onclick="return confirm('Remover este utilizador?')">Remover</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
