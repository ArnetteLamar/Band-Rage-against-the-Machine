<?php
require __DIR__ . '/../includes/helpers.php';   // h(), session, base_url()
require __DIR__ . '/_catalog.php';              // catálogo estático
require __DIR__ . '/_cart.php';                 // helpers do carrinho

$page_title = 'Loja';
$logo_src   = base_url() . '/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';

/** Quantidades já no carrinho (para abater ao stock visível) */
$IN_CART = [];
foreach (cart_get() as $row) {
  $pid  = (int)($row['pid'] ?? 0);
  $size = strtoupper((string)($row['size'] ?? ''));
  $qty  = (int)($row['qty'] ?? 0);
  if ($pid > 0 && $qty > 0) {
    $IN_CART[$pid][$size] = ($IN_CART[$pid][$size] ?? 0) + $qty;
  }
}

// transforma catálogo em array simples para loop
$products = $CATALOG;
?>
<h1 class="text mb-4">Loja oficial</h1>

<p class="mt-4">
  <a class="btn btn-light btn-sm text-danger border" href="<?= h(base_url()) ?>/shop/cart.php">
    <i class="fa-solid fa-cart-shopping me-1"></i> Ver carrinho (<?= cart_count() ?>)
  </a>
</p>

<?php if (!empty($_SESSION['flash'])): ?>
  <?php foreach ($_SESSION['flash'] as $msg): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <?= h($msg) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
    </div>
  <?php endforeach; unset($_SESSION['flash']); ?>
<?php endif; ?>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
<?php foreach ($products as $id => $p): ?>
  <?php
    $pid   = (int)$id;
    $sizes = $p['sizes'] ?? [];

    // tamanho/stock por defeito com base no stock disponível (catálogo - carrinho)
    $defaultSize  = null;
    $defaultStock = 0;
    foreach ($sizes as $sz => $stk) {
      $reserved = (int)($IN_CART[$pid][strtoupper($sz)] ?? 0);
      $avail    = max(0, (int)$stk - $reserved);
      if ($defaultSize === null) { $defaultSize = $sz; $defaultStock = $avail; }
      if ($avail > 0) { $defaultSize = $sz; $defaultStock = $avail; break; }
    }
  ?>
  <div class="col" id="p<?= $pid ?>">
    <article class="card bg-dark border border-secondary h-100">
      <img src="<?= h($p['image'] ?: (base_url() . '/uploads/img/album1.jpg')) ?>"
           class="card-img-top" alt="<?= h($p['name']) ?>"
           style="height:220px;object-fit:cover">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title text-danger"><?= h($p['name']) ?></h5>
        <p class="card-text small flex-grow-1"><?= nl2br(h($p['desc'] ?? '')) ?></p>

        <div class="mb-2 d-flex align-items-center justify-content-between">
          <strong>€ <?= number_format((float)$p['price'], 2) ?></strong>
          <span class="small text-secondary">
            Stock: <span class="stock-label"><?= $defaultStock > 0 ? $defaultStock : '—' ?></span>
          </span>
        </div>

        <form method="post" action="<?= h(base_url()) ?>/shop/add_to_cart.php" class="mt-auto d-flex gap-2 flex-wrap">
          <input type="hidden" name="id" value="<?= $pid ?>">
          <input type="hidden" name="return" value="<?= h($_SERVER['REQUEST_URI']) ?>#p<?= $pid ?>">

          <?php if (!empty($sizes)): ?>
            <select name="size" class="form-select form-select-sm js-size" style="max-width:140px">
              <?php foreach ($sizes as $sz => $stk): ?>
                <?php
                  $reserved = (int)($IN_CART[$pid][strtoupper($sz)] ?? 0);
                  $avail    = max(0, (int)$stk - $reserved);
                ?>
                <option value="<?= h($sz) ?>"
                        data-stock="<?= $avail ?>"
                        <?= $sz === $defaultSize ? 'selected' : '' ?>>
                  <?= h($sz) ?><?= ($avail > 0) ? '' : ' (esgotado)' ?>
                </option>
              <?php endforeach; ?>
            </select>
          <?php else: ?>
            <input type="hidden" name="size" value="">
          <?php endif; ?>

          <input class="form-control form-control-sm"
                 type="number" name="qty" value="1" min="1" style="max-width:90px"
                 <?= $defaultStock > 0 ? '' : 'disabled' ?>>
          <button class="btn btn-danger btn-sm" type="submit" <?= $defaultStock > 0 ? '' : 'disabled' ?>>
            Adicionar
          </button>
        </form>
      </div>
    </article>
  </div>
<?php endforeach; ?>
</div>

<script>
function updateCardFromSelect(sel) {
  const card = sel.closest('.card');
  if (!card) return;
  const stockLabel = card.querySelector('.stock-label');
  const qtyInput   = card.querySelector('input[name="qty"]');
  const btn        = card.querySelector('button[type="submit"]');

  const opt = sel.selectedOptions[0];
  const stk = parseInt(opt?.getAttribute('data-stock') || '0', 10);

  if (stockLabel) stockLabel.textContent = stk > 0 ? String(stk) : '—';
  if (qtyInput) {
    qtyInput.max = Math.max(0, stk);
    if (stk === 0) {
      qtyInput.value = 1;
      qtyInput.disabled = true;
    } else {
      qtyInput.disabled = false;
      if (parseInt(qtyInput.value || '1', 10) > stk) qtyInput.value = Math.max(1, stk);
    }
  }
  if (btn) btn.disabled = stk === 0;
}

document.addEventListener('change', (e) => {
  if (e.target && e.target.matches('.js-size')) {
    updateCardFromSelect(e.target);
  }
});

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.js-size').forEach(updateCardFromSelect);
});
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
