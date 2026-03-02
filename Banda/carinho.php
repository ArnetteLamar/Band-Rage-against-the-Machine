<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RageAgainstMachine</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css" integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@200..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" /> 
    <link rel="stylesheet" href="style.css">
</head>

<header class="bg text-light py-2">
        <nav class="container navbar navbar-expand-lg navbar-dark">
            <img src="img/logoRage.png" width="90px" height="80px" alt="Logo">
            <div class="collapse navbar-collapse" id="navbarNav">
              <div class="navbar-nav ml-auto">
              <a class="navbar-brand" href="https://en.wikipedia.org/wiki/Rage_Against_the_Machine">Rage Against Machine</a>
              <button class="navbar-toggler" type="button" data-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
              </button>
                  <li class="nav-item">
                    <a class="nav-link off" aria-current="page" href="index.html">Home</a>
                    </li>
                  <li class="nav-item">
                    <a class="nav-link" href="sobre.html">Sobre</a>
                  </li>
                 <li class="nav-item">
                    <a class="nav-link" href="tour.html">Tour</a>
                </li>
                  <li class="nav-item">
                    <a class="nav-link" href="contactos.html">Contactos</a>
                  </li>
                <li class="nav-item">
                 <a class="nav-link" href="albuns.html">Álbuns<i class="fa-solid fa-hand-fist"></i></a>

                </li>
                  
                
               
              </div>
            </nav>
    </header>






<body class="bg-light">

<section class="container my-5">
  <h2 class="text-center mb-4">Carrinho</h2>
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
      <label for="quantidade" class="form-label">Morada</label>
      <input type="number" class="form-control" id="quantidade" min="1" max="10" required>
      <div class="invalid-feedback">Insere uma quantidade entre 1 e 10.</div>
    </div>

  



    <div class="mb-3">
      <label for="comentario" class="form-label">Comentários Adicionais (opcional)</label>
      <textarea class="form-control" id="comentario" rows="3"></textarea>
    </div>

    <button type="submit" class="btn btn-danger">Comprar</button>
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

<?php require __DIR__ . '/partials/footer.php'; ?>



































 <footer class="bg-dark text-white text-center py-3">
        <div class="conteinerfooter text-center">
            <p>Copyright © 2025 Rage Against Machine | Rock | Politica de Privacidade</p>
            <div class="MT-3">
                <a href="https://www.facebook.com/RATM/" class="text-alight"><i class="fa-brands fa-facebook"></i></a>
                <a href="https://x.com/RATM" class="text-alight"><i class="fa-brands fa-twitter"></i></a>
                <a href="https://www.youtube.com/channel/UCm_W_hbwbzJE8w52jZ2NO0A" class="text-alight"><i class="fa-brands fa-youtube"></i></a>
                <a href="https://www.instagram.com/rageagainstthemachine/" class="text-alight"><i class="fa-brands fa-instagram"></i></a>
                <a href="https://open.spotify.com/intl-pt/artist/2d0hyoQ5ynDBnkvAbJKORj?si=0dYnhj6GTZiBIcSvlgqnwg&nd=1&dlsi=e0445594e1b54442" class="text-alight"><i class="fa-brands fa-spotify"></i></a>
            

        </div>
    


    </footer>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.min.js" integrity="sha384-RuyvpeZCxMJCqVUGFI0Do1mQrods/hhxYlcVfGPOfQtPJh0JCw12tUAZ/Mv10S7D" crossorigin="anonymous"></script>

</body>
</html>