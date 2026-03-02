<?php

$footer_logo = $footer_logo ?? ($BASE_URL . '\uploads\img\logoRage.png');
?>
</main>

<footer class="site-footer py-4 mt-5">
  <div class="container d-flex flex-wrap align-items-center gap-3">
    <img src="<?= htmlspecialchars($footer_logo, ENT_QUOTES, 'UTF-8') ?>"
         alt="Logo" width="64" height="64" style="object-fit:contain">
    <div class="ms-auto d-flex gap-3">
      <a href="https://www.facebook.com/RATM/" class="text-success"><i class="fa-brands fa-facebook"></i></a>
      <a href="https://www.instagram.com/rageagainstthemachine/?hl=en" class="text-success"><i class="fa-brands fa-instagram"></i></a>
      <a href="https://www.youtube.com/channel/UCm_W_hbwbzJE8w52jZ2NO0A" class="text-success"><i class="fa-brands fa-youtube"></i></a>
      <a href="https://open.spotify.com/intl-pt/artist/2d0hyoQ5ynDBnkvAbJKORj" class="text-success"><i class="fa-brands fa-spotify"></i></a>
    </div>
  </div>
  <p class="container small text-secondary mt-3 mb-0">&copy; <?= date('Y') ?> Banda/Artista. Todos os direitos reservados.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
