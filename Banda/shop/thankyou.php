<?php
require __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../includes/config.php';

$orderId = (int)($_GET['order'] ?? 0);
$o = null;

if ($orderId) {
  $st = $pdo->prepare('SELECT id, pay_method, status, total, entidade, referencia FROM orders WHERE id=?');
  $st->execute([$orderId]);
  $o = $st->fetch();
}

// helpers locais
$fmt = fn($n) => number_format((float)$n, 2, ',', '.');

$page_title = 'Obrigado';
$logo_src   = base_url() . '/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';
?>
<div class="container py-4">
  <h1 class="text-danger mb-3">Obrigado!</h1>

  <?php if (!$o): ?>
    <p class="text-secondary">Recebemos o teu pedido. Se não fores redirecionado automaticamente pelo método de pagamento, verifica o email para mais instruções.</p>

  <?php else: ?>
    <?php
      $pay  = strtolower((string)$o['pay_method']);
      $stat = strtolower((string)$o['status']);
      $total= $fmt($o['total'] ?? 0);
    ?>

    <?php if ($pay === 'iban' || $pay === 'transfer' || $pay === 'transferencia' ): ?>
      <p>Recebemos o teu pedido. Para concluir, efetua a transferência bancária:</p>
      <ul>
        <li>Titular: Rage Store</li>
        <li>IBAN: <code>PT50 0002 0123 1234 5678 9015 4</code></li>
        <li>Valor: <strong>€ <?= h($total) ?></strong></li>
      </ul>
      <p class="text-secondary">Estado: <?= h($stat === 'awaiting_transfer' ? 'A aguardar transferência' : strtoupper($stat)) ?>.</p>

    <?php elseif ($pay === 'multibanco' || $pay === 'mb' ): ?>
      <div class="bg-dark border border-secondary rounded p-3">
        <h5 class="text-danger mb-2">Pagamento por Multibanco</h5>
        <p class="mb-1">Entidade: <strong><?= h($o['entidade'] ?? '12345') ?></strong></p>
        <p class="mb-1">Referência: <strong><?= isset($o['referencia']) ? chunk_split(h($o['referencia']),3,' ') : '—' ?></strong></p>
        <p class="mb-0">Montante: <strong><?= h($total) ?> €</strong></p>
      </div>
      <p class="text-secondary mt-3">Estado: <?= h($stat ?: 'Pendente') ?>. Receberás confirmação por email após o pagamento.</p>

    <?php elseif ($pay === 'mbway'): ?>
      <p>Recebemos o teu pedido. Vais receber uma notificação **MB WAY** no teu telemóvel para autorizar o pagamento.</p>
      <p class="text-secondary">Valor: <strong>€ <?= h($total) ?></strong>. Estado: <?= h($stat ?: 'Pendente') ?>.</p>

    <?php elseif ($pay === 'paypal'): ?>
      <?php if ($stat === 'paid' || $stat === 'completed' || $stat === 'approved'): ?>
        <p class="text-secondary">Pagamento **PayPal** concluído com sucesso. Valor: <strong>€ <?= h($total) ?></strong>.</p>
      <?php else: ?>
        <p class="text-secondary">Se escolheste **PayPal**, o pagamento está a ser processado. Assim que for aprovado, receberás confirmação por email.</p>
      <?php endif; ?>

    <?php else: ?>
      <p class="text-secondary">Recebemos o teu pedido. Método de pagamento: <strong><?= h(strtoupper($pay) ?: '—') ?></strong>. Valor: <strong>€ <?= h($total) ?></strong>.</p>
    <?php endif; ?>
  <?php endif; ?>

  <a class="btn btn-outline-light mt-3" href="<?= h(base_url()) ?>/shop/products.php">
    Voltar à loja
  </a>
</div>
<?php require __DIR__ . '/../partials/footer.php'; ?>
