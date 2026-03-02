<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../includes/auth.php';
require_admin();

if (isset($_POST['process'], $_POST['id'])) {
  $id = (int)$_POST['id'];
  $pdo->prepare('UPDATE orders SET processed=1 WHERE id=?')->execute([$id]);
  header('Location: /Banda/admin/orders.php'); exit;
}

$orders = $pdo->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();
$stItems = $pdo->prepare('SELECT name,size,price,qty FROM order_items WHERE order_id=?');

$page_title = 'Admin — Encomendas';
$logo_src   = '/Banda/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';
?>
<h1 class="text-danger mb-3">Encomendas</h1>

<?php if (!$orders): ?>
  <div class="alert alert-info">Sem encomendas ainda.</div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-dark align-middle">
      <thead><tr><th>#</th><th>Data</th><th>Email / Utilizador</th><th>Itens</th><th>Total</th><th>Estado</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($orders as $o): ?>
        <?php $stItems->execute([$o['id']]); $items=$stItems->fetchAll(); ?>
        <tr>
          <td><?= (int)$o['id'] ?></td>
          <td><?= h($o['created_at']) ?></td>
          <td><?= h($o['email']) ?><?= $o['user_id']? ' · user #'.(int)$o['user_id'] : '' ?></td>
          <td>
            <ul class="m-0">
              <?php foreach($items as $it): ?>
                <li class="small"><?= h($it['name']) ?> (<?= h($it['size']) ?>) × <?= (int)$it['qty'] ?> — € <?= number_format($it['price'],2) ?></li>
              <?php endforeach; ?>
            </ul>
          </td>
          <td>€ <?= number_format($o['total'],2) ?></td>
          <td>
            <?= $o['processed'] ? '<span class="badge text-bg-success">Processada</span>' : '<span class="badge text-bg-warning">Pendente</span>' ?>
          </td>
          <td class="text-end">
            <?php if (!$o['processed']): ?>
              <form method="post">
                <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                <button class="btn btn-sm btn-outline-success" name="process" value="1">Marcar processada</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../partials/footer.php'; ?>
