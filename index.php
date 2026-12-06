<?php
require_once __DIR__ . "/config.php";
$pagina = "index";
$titulo = $nome_associacao;
include __DIR__ . "/includes/cabecalho.php";
?>
  <header class="hero-associacao text-center">
    <div class="container">
      <h1 class="display-5 fw-bold"><?= $nome_associacao ?></h1>
      <p class="lead mx-auto" style="max-width: 640px;"><?= $slogan ?></p>
      <a href="cadastro.php" class="btn btn-light btn-lg fw-semibold mt-2">
        <i class="bi bi-person-plus-fill me-1"></i> Cadastre-se como morador
      </a>
    </div>
  </header>

  <section class="secao">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-12 col-lg-6">
          <h2 class="titulo-secao">Quem somos</h2>
          <p>A <?= $nome_associacao ?> representa os moradores do bairro perante o poder público e as empresas de serviços, além de organizar atividades comunitárias e zelar pelas áreas de uso comum, como a praça, o salão de festas e o parque infantil.</p>
          <p>Nosso trabalho é feito por moradores voluntários, eleitos a cada dois anos em assembleia geral. Participe: quanto mais moradores cadastrados, mais forte é a nossa voz.</p>
        </div>
        <div class="col-12 col-lg-6">
          <div class="row g-3">
            <?php foreach ($numeros as $n): ?>
              <div class="col-12 col-sm-6">
                <div class="p-4 text-center border rounded-3 h-100">
                  <div class="fs-2 fw-bold text-success-emphasis"><?= $n[0] ?></div>
                  <div class="text-muted"><?= $n[1] ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="secao secao-alt">
    <div class="container">
      <h2 class="titulo-secao text-center">O que a associação oferece</h2>
      <div class="row g-4">
        <?php // array_slice pega so os 4 primeiros servicos do array ?>
        <?php foreach (array_slice($servicos, 0, 4) as $s): ?>
          <div class="col-12 col-md-6 col-lg-3">
            <div class="card card-servico p-3">
              <div class="card-body text-center">
                <i class="bi <?= $s["icone"] ?> card-icone"></i>
                <h5 class="card-title mt-3"><?= $s["nome"] ?></h5>
                <p class="card-text text-muted"><?= $s["descricao"] ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="text-center mt-4">
        <a href="servicos.php" class="btn btn-associacao">Ver todos os serviços</a>
      </div>
    </div>
  </section>
<?php include __DIR__ . "/includes/rodape.php"; ?>
