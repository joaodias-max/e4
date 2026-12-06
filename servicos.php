<?php
require_once __DIR__ . "/config.php";
$pagina = "servicos";
$titulo = "Serviços";
$heroTitulo = "Serviços da associação";
$heroTexto  = "Veja o que oferecemos aos moradores, os prazos e como solicitar.";
include __DIR__ . "/includes/cabecalho.php";
?>
  <section class="secao">
    <div class="container">
      <h2 class="titulo-secao">Nossos serviços</h2>
      <div class="row g-4">
        <?php foreach ($servicos as $s): // um card para cada item do array ?>
          <div class="col-12 col-md-6 col-lg-4">
            <div class="card card-servico p-3">
              <div class="card-body">
                <i class="bi <?= $s["icone"] ?> card-icone"></i>
                <h5 class="card-title mt-3"><?= $s["nome"] ?></h5>
                <p class="card-text text-muted"><?= $s["descricao"] ?></p>

                <p class="fw-bold text-success-emphasis mb-2">
                  <?php if ($s["preco"] == 0): ?>
                    Gratuito
                  <?php else: ?>
                    R$ <?= number_format($s["preco"], 2, ",", ".") ?>
                  <?php endif; ?>
                </p>

                <?php // if/else: a informacao que muda e a cor do badge ?>
                <?php if ($s["disponivel"]): ?>
                  <span class="badge bg-success">Disponível</span>
                <?php else: ?>
                  <span class="badge bg-danger">Indisponível</span>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="secao secao-alt">
    <div class="container">
      <h2 class="titulo-secao">Prazos e valores</h2>
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle table-associacao">
          <thead>
            <tr>
              <th scope="col">Serviço</th>
              <th scope="col">Prazo</th>
              <th scope="col">Valor</th>
              <th scope="col" class="d-none d-md-table-cell">Como solicitar</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($servicos as $s): ?>
              <tr>
                <td><?= $s["nome"] ?></td>
                <td><?= $s["prazo"] ?></td>
                <td><?= $s["preco"] == 0 ? "Gratuito" : "R$ " . number_format($s["preco"], 2, ",", ".") ?></td>
                <td class="d-none d-md-table-cell"><?= $s["como"] ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="text-center mt-4">
        <a href="cadastro.php" class="btn btn-associacao btn-lg">Cadastre-se para solicitar</a>
      </div>
    </div>
  </section>
<?php include __DIR__ . "/includes/rodape.php"; ?>
