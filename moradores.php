<?php
require_once __DIR__ . "/config.php";
require __DIR__ . "/conexao.php";
require __DIR__ . "/funcoes.php";

$busca    = trim($_GET["busca"] ?? "");
$bloco    = $_GET["bloco"] ?? "";
$situacao = $_GET["situacao"] ?? "";

$sql = "SELECT * FROM moradores WHERE 1 = 1";
$params = [];

if ($busca !== "") {
    $sql .= " AND (nome_morador LIKE :b1 OR email_morador LIKE :b2 OR numero_apartamento LIKE :b3)";
    $params[":b1"] = $params[":b2"] = $params[":b3"] = "%" . $busca . "%";
}
if (in_array($bloco, BLOCOS, true)) {
    $sql .= " AND bloco_residencial = :bloco";
    $params[":bloco"] = $bloco;
}
if (array_key_exists($situacao, SITUACOES)) {
    $sql .= " AND situacao_moradia = :situacao";
    $params[":situacao"] = $situacao;
}
$sql .= " ORDER BY nome_morador ASC";

$stmt = $pdo->prepare($sql);   
$stmt->execute($params);
$lista = $stmt->fetchAll();   

$totalGeral = $pdo->query("SELECT COUNT(*) FROM moradores")->fetchColumn();
$msg = $_GET["msg"] ?? "";

$pagina = "moradores";
$titulo = "Moradores";
$heroTitulo = "Moradores cadastrados";
$heroTexto  = "Consulte, edite e gerencie os moradores da associação.";
include __DIR__ . "/includes/cabecalho.php";
?>
  <section class="secao">
    <div class="container">

      <?php if ($msg === "criado"):   ?><div class="alert alert-success">Morador cadastrado com sucesso!</div><?php endif; ?>
      <?php if ($msg === "editado"):  ?><div class="alert alert-success">Cadastro atualizado com sucesso!</div><?php endif; ?>
      <?php if ($msg === "excluido"): ?><div class="alert alert-success">Morador excluído com sucesso!</div><?php endif; ?>

      <form method="get" action="moradores.php" class="filtros-associacao row g-2 mb-4">
        <div class="col-12 col-md-4">
          <input type="text" class="form-control" name="busca" placeholder="Buscar por nome, e-mail ou apartamento" value="<?= e($busca) ?>">
        </div>
        <div class="col-6 col-md-2">
          <select class="form-select" name="bloco">
            <option value="">Todos os blocos</option>
            <?php foreach (BLOCOS as $b): ?>
              <option value="<?= $b ?>" <?= $bloco === $b ? "selected" : "" ?>>Bloco <?= $b ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-6 col-md-3">
          <select class="form-select" name="situacao">
            <option value="">Todas as situações</option>
            <?php foreach (SITUACOES as $valor => $rotulo): ?>
              <option value="<?= $valor ?>" <?= $situacao === $valor ? "selected" : "" ?>><?= $rotulo ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-12 col-md-3 d-flex gap-2">
          <button type="submit" class="btn btn-associacao flex-fill"><i class="bi bi-search me-1"></i>Filtrar</button>
          <a href="moradores.php" class="btn btn-outline-secondary">Limpar</a>
        </div>
      </form>

      <div class="d-flex justify-content-between align-items-center mb-3">
        <p class="mb-0 text-muted"><?= count($lista) ?> de <?= $totalGeral ?> morador(es)</p>
        <a href="cadastro.php" class="btn btn-associacao"><i class="bi bi-person-plus-fill me-1"></i>Novo morador</a>
      </div>

      <?php if (count($lista) === 0): ?>
        <div class="alert alert-warning">Nenhum morador encontrado.</div>
      <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle table-associacao">
          <thead>
            <tr>
              <th scope="col"></th>
              <th scope="col">Nome</th>
              <th scope="col">Unidade</th>
              <th scope="col" class="d-none d-md-table-cell">Contato</th>
              <th scope="col">Situação</th>
              <th scope="col" class="text-end">Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lista as $mor): ?>
              <tr>
                <td>
                  <?php if ($mor["foto"]): ?>
                    <img src="uploads/<?= e($mor["foto"]) ?>" alt="Foto de <?= e($mor["nome_morador"]) ?>" class="foto-morador">
                  <?php else: ?>
                    <span class="foto-vazia"><i class="bi bi-person-fill"></i></span>
                  <?php endif; ?>
                </td>
                <td><?= e($mor["nome_morador"]) ?></td>
                <td>Bloco <?= e($mor["bloco_residencial"]) ?> · Apto <?= e($mor["numero_apartamento"]) ?></td>
                <td class="d-none d-md-table-cell"><?= e($mor["telefone_morador"]) ?><br><small class="text-muted"><?= e($mor["email_morador"]) ?></small></td>
                <td>
                  <?php // cor do badge muda conforme a situacao ?>
                  <?php if ($mor["situacao_moradia"] === "proprietario"): ?>
                    <span class="badge bg-success">Proprietário</span>
                  <?php elseif ($mor["situacao_moradia"] === "inquilino"): ?>
                    <span class="badge bg-primary">Inquilino</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Outro</span>
                  <?php endif; ?>
                </td>
                <td class="text-end">
                  <div class="d-inline-flex gap-1">
                    <a href="editar.php?id=<?= (int)$mor["id"] ?>" class="btn btn-sm btn-outline-success" title="Editar"><i class="bi bi-pencil-square"></i></a>
                    <?php // DELETE: formulario POST + confirm() do JavaScript ?>
                    <form method="post" action="excluir.php" class="d-inline"
                          onsubmit="return confirm('Excluir o morador <?= e(addslashes($mor["nome_morador"])) ?>? Esta ação não pode ser desfeita.');">
                      <input type="hidden" name="id" value="<?= (int)$mor["id"] ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger" title="Excluir"><i class="bi bi-trash"></i></button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </section>
<?php include __DIR__ . "/includes/rodape.php"; ?>
