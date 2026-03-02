<?php
require __DIR__ . '/banda/includes/config.php';
require __DIR__ . '/banda/includes/helpers.php';
require __DIR__ . '/_cart.php';

$id = (int)($_GET['id'] ?? 0);
$st = $pdo->prepare('SELECT * FROM products WHERE id=?');
$st->execute([$id]);
$p = $st->fetch();
if (!$p) { http_response_code(404); exit('Produto não encontrado'); }

$page_title = $p['name'];
$logo_src   = '/Banda/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';
?>

<div class="row g-4">
  <div class="col-md-5">
    <img src="<?= h($p['image'] ?: '/Banda/uploads/img/album1.jpg') ?>" alt=""
         class="w-100 rounded" style="object-fit:cover;aspect-ratio:4/3">
  </div>
  <div class="col-md-7">
    <h1 class="text-danger"><?= h($p['name']) ?></h1>
    <p class="text-secondary"><?= nl2br(h($p['description'])) ?></p>
    <p class="fs-4 fw-bold">€ <?= number_format((float)$p['price'], 2) ?></p>

    <?php if ((int)$p['stock'] > 0): ?>
   <form method="post" action="<?= h(base_url()) ?>/shop/add_to_cart.php" class="d-inline">
  <input type="hidden" name="pid" value="<?= (int)$p['id'] ?>">
  <input type="hidden" name="size" value="M"><!-- se aplicável -->
  <input type="hidden" name="qty"  value="1">
  <!-- volta para a mesma página depois de adicionar -->
  <input type="hidden" name="return" value="<?= h($_SERVER['REQUEST_URI']) ?>">
  <button class="btn btn-danger btn-sm">Adicionar</button>
</form>

      <p class="small text-secondary mt-2">Stock disponível: <?= (int)$p['stock'] ?></p>
    <?php else: ?>
      <span class="badge text-bg-danger">Esgotado</span>
    <?php endif; ?>
  </div>
</div>

<p class="mt-4"><a class="btn btn-outline-light" href="/Banda/shop/products.php">← Voltar à loja</a></p>
<?php require __DIR__ . '/../partials/footer.php'; ?>
