<?php
// /Banda/shop/cart.php
require __DIR__ . '/_catalog.php';
require __DIR__ . '/_cart.php';
require __DIR__ . '/../includes/helpers.php';

$page_title = 'Carrinho';
$logo_src   = '/Banda/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';

/* --- Ações --- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // Atualizar quantidades (qty[key] => number)
  if (isset($_POST['update']) && !empty($_POST['qty']) && is_array($_POST['qty'])) {
    foreach ($_POST['qty'] as $key => $val) {
      $qty = max(0, (int)$val);
      if (!isset($_SESSION['cart'][$key])) continue;  // chave inválida
      cart_set_by_key($key, $qty);
    }
    $_SESSION['flash'][] = 'Carrinho atualizado.';
    header('Location: /Banda/shop/cart.php'); exit;
  }
}
// Remover item
if (isset($_GET['rm'])) {
  cart_remove_key($_GET['rm']);
  $_SESSION['flash'][] = 'Item removido do carrinho.';
  header('Location: /Banda/shop/cart.php'); exit;
}
// Limpar
if (isset($_GET['clear'])) {
  cart_clear();
  $_SESSION['flash'][] = 'Carrinho limpo.';
  header('Location: /Banda/shop/cart.php'); exit;
}

/* --- Construir linhas --- */
$cart  = cart_get();
$items = [];
$subtotal = 0.0;

foreach ($cart as $key => $row) {
  $pid  = (int)($row['pid'] ?? 0);
  $size = (string)($row['size'] ?? '');
  $qty  = (int)($row['qty'] ?? 0);
  if ($pid < 1 || $qty < 1 || !isset($CATALOG[$pid])) continue;

  $p = $CATALOG[$pid];
  $price = (float)$p['price'];
  $line  = $qty * $price;
  $subtotal += $line;

  $items[] = [
    'key'   => $key,
    'pid'   => $pid,
    'name'  => $p['name'],
    'img'   => $p['image'],
    'size'  => $size,
    'qty'   => $qty,
    'price' => $price,
    'line'  => $line,
  ];
}

/* custos extra (exemplo simples) */
$shipping = $subtotal > 60 ? 0.00 : 4.90;
$total    = $subtotal + $shipping;

/* --- Flash messages --- */
if (!empty($_SESSION['flash'])):
  foreach ($_SESSION['flash'] as $msg): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <?= h($msg) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fechar"></button>
  </div>
<?php endforeach; unset($_SESSION['flash']); endif;



// transforma catálogo em array simples para loop
$products = $CATALOG;

/** QUANTIDADES JÁ NO CARRINHO (para abater ao stock visível) */
$IN_CART = [];
foreach (cart_get() as $row) {
  $pid  = (int)($row['pid'] ?? 0);
  $size = strtoupper((string)($row['size'] ?? ''));
  $qty  = (int)($row['qty'] ?? 0);
  if ($pid > 0 && $qty > 0) {
    $IN_CART[$pid][$size] = ($IN_CART[$pid][$size] ?? 0) + $qty;
  }
}
?>






<h1 class="text mb-4">Carrinho</h1>

<?php if (!$items): ?>
  <div class="alert alert-warning">O carrinho está vazio.</div>
  <a class="btn btn-danger" href="/Banda/shop/products.php">Voltar à loja</a>
<?php else: ?>
  <form method="post">
    <div class="table-responsive">
      <table class="table table-dark align-middle">
        <thead>
          <tr>
            <th>Produto</th>
            <th>Tamanho</th>
            <th>Preço</th>
            <th style="width:140px">Qtd</th>
            <th>Subtotal</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
        
        <?php foreach ($items as $it): ?>
          <tr>
            <td class="d-flex align-items-center gap-2">
              <img src="<?= h($it['img']) ?>" width="56" height="56" style="object-fit:cover;border-radius:6px" alt="">
              <div class="fw-bold"><?= h($it['name']) ?></div>
            </td>
            <td><span class="badge text-bg-secondary"><?= h($it['size']) ?></span></td>
            <td>€ <?= number_format($it['price'], 2) ?></td>
           <td>
            <input type="number"
                class="form-control form-control-sm js-qty"
                name="qty[<?= h($it['key']) ?>]"
                min="0"
                value="<?= (int)$it['qty'] ?>"
                data-key="<?= h($it['key']) ?>"
                data-price="<?= number_format($it['price'], 2, '.', '') ?>"
            >
            </td>

            <td>€ <?= number_format($it['line'], 2) ?></td>
            <td class="text-end">
              <a class="btn btn-sm btn-outline-danger" href="?rm=<?= urlencode($it['key']) ?>">Remover</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
        
      <tfoot>
            <tr>
                <th colspan="4" class="text-end">Subtotal</th>
                <th colspan="2" id="js-subtotal">€ <?= number_format($subtotal,2) ?></th>
            </tr>
            <tr>
                <th colspan="4" class="text-end">Portes</th>
                <th colspan="2" id="js-shipping"><?= $shipping==0.0 ? 'Grátis' : '€ '.number_format($shipping,2) ?></th>
            </tr>
            <tr>
                <th colspan="4" class="text-end">Total</th>
                <th colspan="2" id="js-total">€ <?= number_format($total,2) ?></th>
            </tr>
            </tfoot>

      </table>
    </div>

    <div class="d-flex gap-2">
      
      <a class="btn btn-outline-danger" href="?clear=1" onclick="return confirm('Limpar carrinho?');">Limpar carrinho</a>
      <button class="btn btn-outline-light" name="update" value="1">Atualizar quantidades</button>
      <a class="btn btn-danger ms-auto" href="/Banda/shop/checkout.php">Finalizar compra</a>
    </div>
  </form>
<?php endif; ?>

<?php require __DIR__ . '/../partials/footer.php'; ?>

<script>
(function(){
  const fmt = v => '€ ' + (Number(v).toFixed(2).replace('.', ','));
  const parse = v => Number(String(v).replace(',', '.')) || 0;

  // regra dos portes (ajusta se mudares no PHP)
  const shippingRule = subtotal => subtotal > 60 ? 0 : 4.90;

  let submitTimer = null;   // para auto-submit

  function recalcTotals() {
    let subtotal = 0;

    document.querySelectorAll('.js-qty').forEach(inp => {
      const key   = inp.dataset.key;
      const price = parse(inp.dataset.price);
      const qty   = Math.max(0, parseInt(inp.value || '0', 10));
      const line  = price * qty;
      subtotal   += line;

      const cell = document.querySelector('.js-line[data-key="'+key+'"]');
      if (cell) cell.textContent = fmt(line);
    });

    const ship = shippingRule(subtotal);
    const total = subtotal + ship;

    const subEl = document.getElementById('js-subtotal');
    const shipEl = document.getElementById('js-shipping');
    const totEl = document.getElementById('js-total');
    if (subEl) subEl.textContent = fmt(subtotal);
    if (shipEl) shipEl.textContent = ship === 0 ? 'Grátis' : fmt(ship);
    if (totEl) totEl.textContent = fmt(total);
  }

  function scheduleSubmit() {
    // Auto-submit (opcional). Comenta as 2 linhas abaixo se não quiseres auto-gravar.
    clearTimeout(submitTimer);
    submitTimer = setTimeout(() => {
      const form = document.querySelector('form');
      if (form) {
        const hidden = document.createElement('input');
        hidden.type = 'hidden';
        hidden.name = 'update';
        hidden.value = '1';
        form.appendChild(hidden);
        form.submit();
      }
    }, 400); // espera 400ms sem mexer antes de gravar
  }

  document.querySelectorAll('.js-qty').forEach(inp => {
    // recalc ao carregar
    recalcTotals();
    // recalc a cada alteração
    ['input','change'].forEach(ev => {
      inp.addEventListener(ev, () => {
        recalcTotals();
        scheduleSubmit(); // comenta se não quiseres auto-submit
      });
    });
  });
})();
</script>

