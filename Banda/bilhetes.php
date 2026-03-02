<?php
$page_title = 'bilhetes';
$logo_src   = '/Banda/uploads/img/logoRage.png'; 
require __DIR__ . '/partials/header.php';
?>







<body class="bg-dark">

<section class="container my-5">
  <h2 class="text-center mb-4">Reserva de Bilhetes</h2>
  <form id="reservaForm" novalidate>
    <div class="mb-3">
      <label for="nome" class="form-label">Nome Completo</label>
      <input type="text" class="form-control" id="nome" required>
      <div class="invalid-feedback">Por favor, insere o teu nome.</div>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email</label>
      <input type="email" class="form-control" id="email" required>
      <div class="invalid-feedback">Email inválido.</div>
    </div>

    <div class="mb-3">
      <label for="quantidade" class="form-label">Número de Bilhetes</label>
      <input type="number" class="form-control" id="quantidade" min="1" max="10" required>
      <div class="invalid-feedback">Insere uma quantidade entre 1 e 10.</div>
    </div>

    <div class="mb-3">
      <label for="tipo" class="form-label">Bilhete(País)</label>
      <select class="form-select" id="tipo" required>
        <option value="">Seleciona uma opção    </option>
        <option value="Portugal">Portugal</option>
        <option value="Espanha">Espanha</option>
        <option value="França">França</option>
      </select>
      <div class="invalid-feedback">Escolhe o tipo de bilhete.</div>
    </div>

    <div class="mb-3">
      <label for="data" class="form-label">Data do Evento</label>
      <input type="date" class="form-control" id="data" required>
      <div class="invalid-feedback">Escolhe a data.</div>
    </div>

    <div class="mb-3">
      <label for="comentario" class="form-label">Comentários Adicionais (opcional)</label>
      <textarea class="form-control" id="comentario" rows="3"></textarea>
    </div>

    <button type="submit" class="btn btn-danger">Reservar</button>
  </form>

 
  <div class="mt-5 d-none" id="resumoReserva">
    <h4>Resumo da Tua Reserva:</h4>
    <ul class="list-group">
      <li class="list-group-item"><strong>Nome:</strong> <span id="resNome"></span></li>
      <li class="list-group-item"><strong>Email:</strong> <span id="resEmail"></span></li>
      <li class="list-group-item"><strong>Quantidade:</strong> <span id="resQtd"></span></li>
      <li class="list-group-item"><strong>Tipo:</strong> <span id="resTipo"></span></li>
      <li class="list-group-item"><strong>Data:</strong> <span id="resData"></span></li>
      <li class="list-group-item"><strong>Comentários:</strong> <span id="resComent"></span></li>
    </ul>
  </div>
</section>

<script>
  document.getElementById("reservaForm").addEventListener("submit", function (event) {
    event.preventDefault();

    const nome = document.getElementById("nome");
    const email = document.getElementById("email");
    const quantidade = document.getElementById("quantidade");
    const tipo = document.getElementById("tipo");
    const data = document.getElementById("data");
    const comentario = document.getElementById("comentario");

    let valido = true;

    
    if (nome.value.trim() === "") {
      nome.classList.add("is-invalid");
      valido = false;
    } else {
      nome.classList.remove("is-invalid");
    }

    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email.value)) {
      email.classList.add("is-invalid");
      valido = false;
    } else {
      email.classList.remove("is-invalid");
    }

   
    if (quantidade.value < 1 || quantidade.value > 10) {
      quantidade.classList.add("is-invalid");
      valido = false;
    } else {
      quantidade.classList.remove("is-invalid");
    }

    
    if (tipo.value === "") {
      tipo.classList.add("is-invalid");
      valido = false;
    } else {
      tipo.classList.remove("is-invalid");
    }

    
    if (data.value === "") {
      data.classList.add("is-invalid");
      valido = false;
    } else {
      data.classList.remove("is-invalid");
    }

    
    if (valido) {
      document.getElementById("resNome").textContent = nome.value;
      document.getElementById("resEmail").textContent = email.value;
      document.getElementById("resQtd").textContent = quantidade.value;
      document.getElementById("resTipo").textContent = tipo.options[tipo.selectedIndex].text;
      document.getElementById("resData").textContent = data.value;
      document.getElementById("resComent").textContent = comentario.value || "Nenhum";

      document.getElementById("resumoReserva").classList.remove("d-none");
      document.getElementById("reservaForm").reset();
    }
  });
</script>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js" integrity="sha384-RuyvpeZCxMJCqVUGFI0Do1mQrods/hhxYlcVfGPOfQtPJh0JCw12tUAZ/Mv10S7D" crossorigin="anonymous"></script>

<?php require __DIR__ . '/partials/footer.php'; ?>