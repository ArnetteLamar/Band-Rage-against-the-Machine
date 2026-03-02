<?php
require __DIR__ . '/includes/helpers.php'; // para base_url() e h()

$page_title = 'Contactos';
$logo_src   = base_url() . '/uploads/img/logoRage.png';
require __DIR__ . '/partials/header.php';

$base = rtrim(base_url(), '/');
$esc  = function($v){ return function_exists('h') ? h($v) : htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); };
?>

<section class="container my-5">
  <h2 class="text-center mb-4">Contacta-nos</h2>

  <!-- mensagens JS -->
  <div id="contact-alert" class="alert d-none" role="alert"></div>

  <form id="contactForm" method="post" action="<?= $esc($base) ?>/api/contact/submit.php" novalidate>
    <div class="mb-3">
      <label for="nome" class="form-label">Nome</label>
      <input type="text" class="form-control" id="nome" name="nome" placeholder="O teu nome" required>
      <div class="invalid-feedback">Por favor, insere o teu nome.</div>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" name="email" placeholder="teu@email.com" required>
      <div class="invalid-feedback">Por favor, insere um email válido.</div>
    </div>

    <div class="mb-3">
      <label for="telefone" class="form-label">Telefone (opcional)</label>
      <input type="tel" class="form-control" id="telefone" name="telefone" placeholder="Ex: 912345678">
    </div>

    <div class="mb-3">
      <label for="assunto" class="form-label">Assunto</label>
      <select class="form-select" id="assunto" name="assunto" required>
        <option value="">Seleciona um assunto</option>
        <option value="suporte">Suporte</option>
        <option value="info">Informações</option>
        <option value="reclamacao">Reclamação</option>
        <option value="outros">Outros</option>
      </select>
      <div class="invalid-feedback">Por favor, seleciona um assunto.</div>
    </div>

    <div class="mb-3">
      <label for="mensagem" class="form-label">Mensagem</label>
      <textarea class="form-control" id="mensagem" name="mensagem" rows="4" placeholder="Escreve a tua mensagem..." required></textarea>
      <div class="invalid-feedback">Por favor, escreve a tua mensagem.</div>
    </div>

    
    <input type="text" name="website" id="website" class="d-none" tabindex="-1" autocomplete="off">

    <button type="submit" class="btn btn-danger">
      <span class="btn-text">Enviar</span>
      <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
    </button>
  </form>
</section>

<script>
(function(){
  const form   = document.getElementById('contactForm');
  const alertB = document.getElementById('contact-alert');
  if (!form || !alertB) return;

  const btn    = form.querySelector('button[type=submit]');
  const btnTxt = btn ? btn.querySelector('.btn-text') : null;
  const spin   = btn ? btn.querySelector('.spinner-border') : null;

  function showAlert(type, msg) {
    alertB.className = 'alert alert-' + type;
    alertB.textContent = msg;
    alertB.classList.remove('d-none');
  }
  function clearAlert() {
    alertB.classList.add('d-none');
    alertB.textContent = '';
  }
  function setBusy(busy){
    if (!btn) return;
    btn.disabled = !!busy;
    if (btnTxt) btnTxt.textContent = busy ? 'A enviar...' : 'Enviar';
    if (spin)   spin.classList.toggle('d-none', !busy);
  }

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    clearAlert();

    if (!form.checkValidity()) {
      form.classList.add('was-validated');
      showAlert('danger', 'Verifica os campos em falta.');
      return;
    }

    setBusy(true);
    try {
      const fd  = new FormData(form);
      const res = await fetch(form.action, {
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      });

      let data = null;
      try { data = await res.json(); } catch(e) {
        showAlert('danger', 'Resposta inválida do servidor.');
        return;
      }

      if (!res.ok || !data?.ok) {
        showAlert('danger', data?.error || 'Não foi possível enviar a mensagem.');
        return;
      }

      showAlert('success', 'Mensagem enviada com sucesso!');
      form.reset();
      form.classList.remove('was-validated');
    } catch (err) {
      showAlert('danger', 'Erro de rede. Tenta novamente.');
    } finally {
      setBusy(false);
    }
  });
})();
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>
