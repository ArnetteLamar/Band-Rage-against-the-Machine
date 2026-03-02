<?php
require __DIR__ . '/../includes/config.php';
require __DIR__ . '/../includes/helpers.php';
require __DIR__ . '/../includes/auth.php';
require_admin();

$page_title = 'Admin — Painel';
$logo_src   = '/Banda/uploads/img/logoRage.png';
require __DIR__ . '/../partials/header.php';
?>
<h1 class="text mb-4">Painel de Administração</h1>

<div class="row g-3">
  <div class="col-md-4">
    <div class="card bg-dark border border-secondary h-100">
      <div class="card-body">
        <h5 class="card-title text">Utilizadores</h5>
        <p class="card-text">Listar, editar e remover utilizadores.</p>
        <a class="btn btn-danger" href="/Banda/admin/users.php">Gerir utilizadores</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card bg-dark border border-secondary h-100">
      <div class="card-body">
        <h5 class="card-title text">Produtos</h5>
        <p class="card-text">Adicionar, editar e remover produtos e stock.</p>
        <a class="btn btn-danger" href="/Banda/admin/products.php">Gerir produtos</a>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card bg-dark border border-secondary h-100">
      <div class="card-body">
        <h5 class="card-title text">Encomendas</h5>
        <p class="card-text">Ver e marcar como processadas.</p>
        <a class="btn btn-danger" href="/Banda/admin/orders.php">Gerir encomendas</a>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
