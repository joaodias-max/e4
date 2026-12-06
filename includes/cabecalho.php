<?php
require_once __DIR__ . "/../config.php";
$pagina = $pagina ?? "";
$titulo = $titulo ?? $nome_curto;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($titulo) ?> | <?= $nome_curto ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Inter:wght@400;500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark navbar-associacao sticky-top">
    <div class="container">
      <a class="navbar-brand" href="index.php"><i class="bi bi-houses-fill me-2"></i><?= $nome_curto ?></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menuPrincipal">
        <ul class="navbar-nav ms-auto">
          <?php foreach ($menu as $chave => $item): ?>
            <li class="nav-item">
              <a class="nav-link <?= $chave === $pagina ? 'active' : '' ?>" href="<?= $item[0] ?>"><?= $item[1] ?></a>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </nav>

  <?php if (!empty($heroTitulo)): ?>
  <header class="hero-associacao text-center">
    <div class="container">
      <h1 class="display-6 fw-bold"><?= $heroTitulo ?></h1>
      <p class="lead mx-auto" style="max-width: 640px;"><?= $heroTexto ?? "" ?></p>
    </div>
  </header>
  <?php endif; ?>
