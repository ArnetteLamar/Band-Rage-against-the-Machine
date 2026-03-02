<?php
$page_title = 'Home';
require __DIR__ . '/../partials/header.php';
?>
<section class="text-center">
  <h1 class="display-4 text-success">Bem-vindo(a) ao site oficial</h1>
  <p class="lead">Últimas novidades, lançamentos e concertos.</p>

  <!-- Exemplo de “hero”/carrossel — cola aqui o teu HTML original se preferires -->
  <div class="ratio ratio-16x9 rounded-4 overflow-hidden border border-success-subtle my-4">
    <img src="../img/hero.jpg" alt="Banda" style="object-fit:cover">
  </div>

  <a class="btn btn-success" href="tour.php">Ver Tour</a>
</section>
<?php require __DIR__ . '/../partials/footer.php'; ?>
