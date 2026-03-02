<?php
// /Banda/shop/checkout.php
require __DIR__ . '/_catalog.php';
require __DIR__ . '/_cart.php';
require __DIR__ . '/../includes/helpers.php';

if (!cart_get()) {
  $_SESSION['flash'][] = 'O carrinho está vazio.';
  header('Location: /Banda/shop/cart.php'); exit;
}

/* Recalcular itens a partir do catálogo */
$items=[]; $subtotal=0.0;
foreach (cart_get() as $row) {
  $pid  = (int)($row['pid'] ?? 0);
  $size = (string)($row['size'] ?? '');
  $qty  = (int)($row['qty'] ?? 0);
  if ($pid<1 || $qty<1 || !isset($CATALOG[$pid])) continue;
  $p     = $CATALOG[$pid];
  $price = (float)$p['price'];
  $line  = $price * $qty;
  $subtotal += $line;
  $items[] = ['name'=>$p['name'],'img'=>$p['image'],'size'=>$size,'qty'=>$qty,'price'=>$price,'line'=>$line];
}
$shipping = $subtotal > 60 ? 0.00 : 4.90;
$total    = $subtotal + $shipping;

/* === ÚNICO POST HANDLER === */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $nome   = trim($_POST['nome'] ?? '');
  $email  = trim($_POST['email'] ?? '');
  $morada = trim($_POST['morada'] ?? '');
  $pay    = $_POST['pay_method'] ?? '';

  $errors = [];
  if ($nome==='') $errors[] = 'Indica o teu nome.';
  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email inválido.';
  if ($morada==='') $errors[] = 'Indica a morada.';
  if (!in_array($pay, ['mbway','iban','paypal'], true)) $errors[] = 'Escolhe uma forma de pagamento.';

  if ($pay === 'mbway') {
    $mb = preg_replace('/\D+/', '', $_POST['mbway_phone'] ?? '');
    if (!preg_match('/^9\d{8}$/', $mb)) $errors[] = 'Telemóvel MB WAY inválido (formato 9XXXXXXXX).';
  }

  if ($errors) {
    $_SESSION['flash'] = $errors;
    header('Location: /Banda/shop/checkout.php'); exit;
  }

  // EXEMPLO: cria encomenda (a tua tabela pode ser diferente)
  // require __DIR__ . '/../includes/config.php'; // se ainda não tens o $pdo aqui
  // $pdo->prepare('INSERT INTO orders (customer_email,total,pay_method,status,created_at) VALUES (?,?,?,?,NOW())')
  //     ->execute([$email, $total, $pay, $pay==='iban'?'awaiting_transfer':'pending']);
  // $orderId = (int)$pdo->lastInsertId();

  // Redireciona conforme o método (simples por agora)
  header('Location: /Banda/shop/thankyou.php'); 
  exit;
}

$page_title='Checkout'; $logo_src='/Banda/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';

/* Flash */
if (!empty($_SESSION['flash'])):
  foreach ($_SESSION['flash'] as $msg): ?>
  <div class="alert alert-danger alert-dismissible fade show" role="alert">
    <?= h($msg) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endforeach; unset($_SESSION['flash']); endif; ?>


<h1 class="text mb-4">Checkout</h1>

<form method="post" class="row g-4 bg-dark border border-secondary rounded p-3">
  <!-- Coluna esquerda: dados -->
  <div class="col-lg-7">
    <div class="mb-2">
      <label class="form-label text-danger">Nome completo</label>
      <input class="form-control" name="nome" required>
    </div>
    <div class="mb-2">
      <label class="form-label text-danger">Email</label>
      <input class="form-control" type="email" name="email" required>
    </div>
    <div class="mb-2">
      <label class="form-label text-danger">Morada</label>
      <textarea class="form-control" name="morada" rows="3" required></textarea>
    </div>
  </div>

  <!-- Coluna direita: pagamento + resumo -->
  <div class="col-lg-5">
    <h5 class="text-danger">Formas de Pagamento</h5>

    <fieldset class="mb-3">
      <legend class="form-label">Forma de pagamento</legend>

      <div class="form-check">
        <input class="form-check-input" type="radio" name="pay_method" id="pm_mbway" value="mbway" required>
        <label class="form-check-label" for="pm_mbway">MB WAY</label>
      </div>

      <div id="mbway_phone_wrap" class="mb-3 d-none">
        <label class="form-label">Telemóvel MB WAY</label>
        <input class="form-control"
               type="tel"
               name="mbway_phone"
               id="mbway_phone"
               inputmode="numeric"
               pattern="^9\d{8}$"
               maxlength="9"
               placeholder="9XXXXXXXX">
        <div class="form-text">Formato: 9 dígitos (ex.: 9XXXXXXXX)</div>
      </div>

      <div class="form-check">
        <input class="form-check-input" type="radio" name="pay_method" id="pm_iban" value="iban" required>
        <label class="form-check-label" for="pm_iban">Transferência bancária (IBAN)</label>
      </div>

      <div id="iban_wrap" class="mb-3 d-none">
        <div class="alert alert-secondary small">
          <strong>Dados para transferência:</strong><br>
          Titular: <span class="text-light">Rage Store</span><br>
          IBAN: <code>PT50 0002 0123 1234 5678 9015 4</code><br>
          BIC/SWIFT: <code>ACTVPTPL</code><br>
          Total: <strong>€ <?= h(number_format((float)$total, 2, ',', '.')) ?></strong>
        </div>
      </div>

      <div class="form-check">
  <input class="form-check-input" type="radio" name="pay_method" id="pm_paypal" value="paypal" required>
  <label class="form-check-label" for="pm_paypal">PayPal</label>
</div>

<div id="paypal_wrap" class="mb-3 d-none">
  <label class="form-label">Email PayPal</label>
  <input
    class="form-control"
    type="email"
    name="paypal_email"
    id="paypal_email"
    placeholder="email@paypal.com"
    autocomplete="email"
    value="<?= h($_POST['paypal_email'] ?? '') ?>">
  <div class="form-text">Usa o email associado à tua conta PayPal.</div>
</div>


      <div id="paypal_wrap" class="mb-3 d-none">
        <div id="paypal-button-container"></div>
      </div>
    </fieldset>

    <div class="bg-dark border border-secondary rounded p-3">
      <h5 class="text-danger">Resumo</h5>
      <ul class="list-group list-group-flush">
        <?php foreach ($items as $it): ?>
          <li class="list-group-item bg-dark text-light d-flex justify-content-between align-items-center">
            <div>
              <div class="fw-bold"><?= h($it['name']) ?></div>
              <div class="small text-secondary">Tam. <?= h($it['size']) ?> · Qtd: <?= (int)$it['qty'] ?></div>
            </div>
            <div>€ <?= number_format($it['line'],2) ?></div>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="mt-3">
        <div class="d-flex justify-content-between">
          <span class="text-secondary">Subtotal</span><span>€ <?= number_format($subtotal,2) ?></span>
        </div>
        <div class="d-flex justify-content-between">
          <span class="text-secondary">Portes</span><span><?= $shipping==0.0?'Grátis':'€ '.number_format($shipping,2) ?></span>
        </div>
        <hr>
        <div class="d-flex justify-content-between fw-bold">
          <span>Total</span><span>€ <?= number_format($total,2) ?></span>
        </div>
      </div>
    </div>

    <div class="mt-2">
      <button type="submit" class="btn btn-danger">Confirmar compra</button>
      <a class="btn btn-outline-light ms-2" href="/Banda/shop/cart.php">Voltar ao carrinho</a>
    </div>
  </div>
</form>

<script>
document.querySelectorAll('input[name="pay_method"]').forEach(r => {
  r.addEventListener('change', () => {
    const val = document.querySelector('input[name="pay_method"]:checked')?.value;

    document.getElementById('mbway_phone_wrap')?.classList.toggle('d-none', val !== 'mbway');
    document.getElementById('iban_wrap')?.classList.toggle('d-none', val !== 'iban');
    document.getElementById('paypal_wrap')?.classList.toggle('d-none', val !== 'paypal');
  });
});

// Se quiseres “máscara” simples, limita a 9 dígitos
const mb = document.getElementById('mbway_phone');
if (mb) {
  mb.addEventListener('input', () => {
    mb.value = mb.value.replace(/\D+/g,'').slice(0,9);
  });
}
</script>



</div>
  


        <script>
        document.addEventListener('DOMContentLoaded', () => {
        const radios = document.querySelectorAll('input[name="pay_method"]');
        const boxes = {
            mbway: document.getElementById('box_mbway'),
            multibanco: document.getElementById('box_multibanco'),
            paypal: document.getElementById('box_paypal')
        };
        function update() {
            const val = document.querySelector('input[name="pay_method"]:checked')?.value;
            for (const k in boxes) boxes[k]?.classList.add('d-none');
            if (val && boxes[val]) boxes[val].classList.remove('d-none');
        }
        radios.forEach(r => r.addEventListener('change', update));
        });
        </script>

        <script>
// [PLACE C] — Mostrar/ocultar o campo de telefone para MB WAY
document.querySelectorAll('input[name="pay_method"]').forEach(r => {
  r.addEventListener('change', () => {
    const show = (r.value === 'mbway' && r.checked);
    document.getElementById('mbway_phone_wrap')
      .classList.toggle('d-none', !show);
  });
});
</script>
<script>
document.querySelectorAll('input[name="pay_method"]').forEach(r => {
  r.addEventListener('change', () => {
    const val = document.querySelector('input[name="pay_method"]:checked')?.value;

    // mostrar/ocultar blocos
    document.getElementById('mbway_phone_wrap')?.classList.toggle('d-none', val !== 'mbway');
    document.getElementById('iban_wrap')?.classList.toggle('d-none', val !== 'iban');
    document.getElementById('paypal_wrap')?.classList.toggle('d-none', val !== 'paypal');

    // tornar o email PayPal obrigatório só quando for PayPal
    const pp = document.getElementById('paypal_email');
    if (pp) {
      pp.required = (val === 'paypal');
      if (val !== 'paypal') { pp.value = ''; } // opcional limpar quando muda
    }
  });
});
</script>

<!-- PayPal JS SDK (SANDBOX: substitui YOUR_CLIENT_ID) -->
<script src="https://www.paypal.com/sdk/js?client-id=YOUR_CLIENT_ID&currency=EUR"></script>
<script>
let orderIdPhp = "<?= isset($orderId) ? (int)$orderId : 0 ?>"; // opcional

function renderPaypal() {
  const wrap = document.getElementById('paypal_wrap');
  if (wrap && !wrap.classList.contains('d-none')) {
    paypal.Buttons({
      createOrder: () => fetch('<?= h(base_url()) ?>/api/paypal/create-order.php', {method:'POST'})
                          .then(r => r.json()).then(d => d.id),
      onApprove: (data) => fetch('<?= h(base_url()) ?>/api/paypal/capture-order.php', {
                        method:'POST',
                        headers:{'Content-Type':'application/json'},
                        body: JSON.stringify({orderID: data.orderID, localOrderId: orderIdPhp})
                      }).then(() => window.location = '<?= h(base_url()) ?>/shop/thankyou.php?order='+orderIdPhp)
    }).render('#paypal-button-container');
  }
}
renderPaypal();

// Re-render quando o utilizador muda para PayPal
document.getElementById('pm_paypal')?.addEventListener('change', () => {
  setTimeout(renderPaypal, 50);
});
</script>

<!-- Troca YOUR_CLIENT_ID pelo teu client-id sandbox -->
<script src="https://www.paypal.com/sdk/js?client-id=YOUR_CLIENT_ID&currency=EUR&intent=CAPTURE"></script>

<script>
// re-render quando escolhe PayPal
document.getElementById('pm_paypal')?.addEventListener('change', () => {
  setTimeout(renderPaypalButton, 50);
});

function renderPaypalButton() {
  const wrap = document.getElementById('paypal_wrap');
  if (!wrap || wrap.classList.contains('d-none')) return;

  // Evita render duplicado
  const container = document.getElementById('paypal-button-container');
  container.innerHTML = '';

  paypal.Buttons({
    style: { layout: 'vertical', shape: 'rect', label: 'paypal' },

    // Cria a ordem no teu servidor
    createOrder: () => fetch('<?= h(base_url()) ?>/api/paypal/create-order.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      // opcional: envia total / carrinho se preferires calcular no servidor
      body: JSON.stringify({})
    }).then(r => r.json()).then(d => d.id),

    // Após o utilizador fazer login/approve no PayPal,
    // capturas no servidor e redirecionas para obrigado
    onApprove: (data) => fetch('<?= h(base_url()) ?>/api/paypal/capture-order.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ orderID: data.orderID })
    }).then(() => {
      window.location = '<?= h(base_url()) ?>/shop/thankyou.php';
    }),

    onCancel: () => {
      // opcional: feedback
    },

    onError: (err) => {
      alert('Ocorreu um erro com o PayPal. Tenta novamente.');
      console.error(err);
    }
  }).render('#paypal-button-container');
}
</script>





<?php require __DIR__ . '/../partials/footer.php'; ?>
