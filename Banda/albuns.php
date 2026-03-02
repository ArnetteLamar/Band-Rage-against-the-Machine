<?php
$page_title = 'Index';
$logo_src   = '/Banda/uploads/img/logoRage.png'; 
require __DIR__ . '/partials/header.php';
?>


<div class="container mt-4">
  <h1 class="mb-4">Discografia de Rage Against the Machine</h1>

  <div class="row row-cols-1 row-cols-md-2 g-4">
    <div class="col">
      <div class="card h-100 bg-dark border border-success-subtle">
        <img
          src="uploads/img//album1.jpg"
          class="card-img-top"
          alt="Capa do álbum Rage Against the Machine (1992)"
        />
        <div class="card-body">
          <h5 class="card-title text-success">Rage Against the Machine (1992)</h5>
          <p class="card-text">
            Álbum de estreia que definiu a fusão entre rap e metal, com
            letras fortemente politizadas. Inclui faixas icónicas como
            "Killing in the Name" e "Bullet in the Head". A capa impactante
            com o monge em autoimolação chamou a atenção do mundo.
          </p>
        </div>
      </div>
    </div>

    <div class="col">
      <div class="card h-100 bg-dark border border-success-subtle">
        <img
          src="uploads/img//album2.jpg"
          class="card-img-top"
          alt="Capa do álbum Evil Empire"
        />
        <div class="card-body">
          <h5 class="card-title text-success">Evil Empire (1996)</h5>
          <p class="card-text">
            Um ataque direto ao imperialismo e à cultura americana. Ganhou
            um Grammy e contém clássicos como "People of the Sun" e "Bulls
            on Parade". A sonoridade evoluiu, mantendo o compromisso
            político.
          </p>
        </div>
      </div>
    </div>

    <div class="col">
      <div class="card h-100 bg-dark border border-success-subtle">
        <img
          src="uploads/img//album3.jpg"
          class="card-img-top"
          alt="Capa do álbum The Battle of Los Angeles"
        />
        <div class="card-body">
          <h5 class="card-title text-success">The Battle of Los Angeles (1999)</h5>
          <p class="card-text">
            Extremamente combativo, inclui faixas como "Testify" e "Guerrilla Radio".
            Considerado um dos maiores álbuns dos anos 90.
          </p>
        </div>
      </div>
    </div>

    <div class="col">
      <div class="card h-100 bg-dark border border-success-subtle">
        <img
          src="uploads/img/album4.jpg"
          class="card-img-top"
          alt="Capa do álbum Renegades"
        />
        <div class="card-body">
          <h5 class="card-title text-success">Renegades (2000)</h5>
          <p class="card-text">
            Álbum de covers lançado após a saída de Zack de la Rocha. A
            banda reinterpreta músicas de artistas como Bob Dylan, Bruce
            Springsteen e Cypress Hill. Uma homenagem à resistência musical.
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
